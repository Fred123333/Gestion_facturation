<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Vue administrateur : consultation seule de toutes les factures. */
class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $invoices = Invoice::with(['client', 'author'])
            ->search($request->search)
            ->status($request->status)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.invoices', [
            'invoices' => $invoices,
            'statuses' => Invoice::STATUSES,
        ]);
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['client', 'items', 'payments', 'author']);

        return view('accountant.invoices.show', ['invoice' => $invoice, 'readonly' => true]);
    }
}
