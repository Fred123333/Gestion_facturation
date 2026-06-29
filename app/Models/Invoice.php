<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Invoice extends Model
{
    use HasFactory;

    /* --- Statuts possibles d'une facture --- */
    public const DRAFT = 'draft';        // Brouillon
    public const SENT = 'sent';          // Envoyée
    public const PAID = 'paid';          // Payée
    public const UNPAID = 'unpaid';      // Impayée
    public const OVERDUE = 'overdue';    // En retard
    public const CANCELLED = 'cancelled';// Annulée

    public const STATUSES = [
        self::DRAFT => 'Brouillon',
        self::SENT => 'Envoyée',
        self::PAID => 'Payée',
        self::UNPAID => 'Impayée',
        self::OVERDUE => 'En retard',
        self::CANCELLED => 'Annulée',
    ];

    protected $fillable = [
        'invoice_number', 'reference', 'client_id', 'created_by',
        'issue_date', 'due_date', 'status', 'notes',
        'subtotal', 'discount_total', 'vat_total', 'total',
        'currency', 'sent_at', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'sent_at' => 'datetime',
            'paid_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'vat_total' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    /* ---------------------------------------------------------------------
     |  Relations
     | -------------------------------------------------------------------- */

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /* ---------------------------------------------------------------------
     |  Scopes de filtrage
     | -------------------------------------------------------------------- */

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return $status ? $query->where('status', $status) : $query;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('invoice_number', 'like', "%{$term}%")
              ->orWhere('reference', 'like', "%{$term}%")
              ->orWhereHas('client', fn (Builder $c) => $c->where('company_name', 'like', "%{$term}%"));
        });
    }

    /* ---------------------------------------------------------------------
     |  Logique métier
     | -------------------------------------------------------------------- */

    /**
     * Génère le prochain numéro de facture : FAC-AAAA-0001.
     * La numérotation repart à 1 chaque année.
     */
    public static function generateNumber(): string
    {
        $year = now()->year;
        $last = static::where('invoice_number', 'like', "FAC-{$year}-%")
            ->orderByDesc('id')
            ->value('invoice_number');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return sprintf('FAC-%d-%04d', $year, $next);
    }

    /** Recalcule les totaux à partir des lignes puis enregistre. */
    public function recalculateTotals(): void
    {
        $subtotal = 0;
        $discount = 0;
        $vat = 0;

        foreach ($this->items as $item) {
            $gross = $item->quantity * $item->unit_price;
            $lineDiscount = $gross * ($item->discount_rate / 100);
            $lineSubtotal = $gross - $lineDiscount;
            $lineVat = $lineSubtotal * ($item->vat_rate / 100);

            $subtotal += $gross;
            $discount += $lineDiscount;
            $vat += $lineVat;
        }

        $this->subtotal = round($subtotal, 2);
        $this->discount_total = round($discount, 2);
        $this->vat_total = round($vat, 2);
        $this->total = round($subtotal - $discount + $vat, 2);
        $this->save();
    }

    /** Montant déjà encaissé. */
    public function amountPaid(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    /** Reste à payer. */
    public function balanceDue(): float
    {
        return max(0, (float) $this->total - $this->amountPaid());
    }

    public function isOverdue(): bool
    {
        return $this->due_date
            && $this->due_date->isPast()
            && ! in_array($this->status, [self::PAID, self::CANCELLED, self::DRAFT]);
    }

    public function isEditable(): bool
    {
        return in_array($this->status, [self::DRAFT, self::SENT, self::UNPAID]);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** Classe Bootstrap associée au statut (badge / couleur). */
    public function statusColor(): string
    {
        return match ($this->status) {
            self::PAID => 'success',
            self::SENT => 'info',
            self::UNPAID => 'warning',
            self::OVERDUE => 'danger',
            self::CANCELLED => 'secondary',
            default => 'light-muted',
        };
    }
}
