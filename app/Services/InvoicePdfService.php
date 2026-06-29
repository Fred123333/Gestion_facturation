<?php

namespace App\Services;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as PdfInstance;

/** Génère le PDF d'une facture à partir de la vue Blade dédiée. */
class InvoicePdfService
{
    public function make(Invoice $invoice): PdfInstance
    {
        $invoice->load(['client', 'items', 'payments', 'author']);

        return Pdf::loadView('invoices.pdf', ['invoice' => $invoice])
            ->setPaper('a4');
    }

    public function fileName(Invoice $invoice): string
    {
        return $invoice->invoice_number.'.pdf';
    }
}
