@php
    /** @var \App\Models\Invoice $invoice */
    $map = [
        \App\Models\Invoice::DRAFT     => ['draft', 'Brouillon'],
        \App\Models\Invoice::SENT      => ['sent', 'Envoyée'],
        \App\Models\Invoice::PAID      => ['paid', 'Payée'],
        \App\Models\Invoice::UNPAID    => ['unpaid', 'Impayée'],
        \App\Models\Invoice::OVERDUE   => ['overdue', 'En retard'],
        \App\Models\Invoice::CANCELLED => ['cancelled', 'Annulée'],
    ];
    [$cls, $label] = $map[$invoice->status] ?? ['draft', $invoice->status];
@endphp
<span class="status status-{{ $cls }}">{{ $label }}</span>
