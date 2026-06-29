<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id', 'product_id', 'description', 'quantity',
        'unit_price', 'vat_rate', 'discount_rate', 'line_subtotal', 'line_total',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'vat_rate' => 'decimal:2',
            'discount_rate' => 'decimal:2',
            'line_subtotal' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Calcule les montants d'une ligne (HT après remise, TVA, TTC).
     * Renvoie un tableau prêt à être enregistré.
     */
    public static function compute(float $quantity, float $unitPrice, float $vatRate, float $discountRate): array
    {
        $gross = $quantity * $unitPrice;
        $discount = $gross * ($discountRate / 100);
        $subtotal = $gross - $discount;          // HT après remise
        $vat = $subtotal * ($vatRate / 100);
        $total = $subtotal + $vat;               // TTC

        return [
            'line_subtotal' => round($subtotal, 2),
            'line_total' => round($total, 2),
            'vat_amount' => round($vat, 2),
            'discount_amount' => round($discount, 2),
        ];
    }
}
