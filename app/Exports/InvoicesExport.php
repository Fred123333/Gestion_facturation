<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InvoicesExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(protected Collection $invoices) {}

    public function collection(): Collection
    {
        return $this->invoices;
    }

    public function headings(): array
    {
        return ['Numéro', 'Client', 'Date', 'Échéance', 'Statut', 'Total HT', 'TVA', 'Total TTC'];
    }

    public function map($invoice): array
    {
        return [
            $invoice->invoice_number,
            optional($invoice->client)->company_name,
            optional($invoice->issue_date)->format('d/m/Y'),
            optional($invoice->due_date)?->format('d/m/Y'),
            $invoice->statusLabel(),
            $invoice->subtotal - $invoice->discount_total,
            $invoice->vat_total,
            $invoice->total,
        ];
    }
}
