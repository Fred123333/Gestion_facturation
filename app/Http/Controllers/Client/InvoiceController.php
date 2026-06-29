<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\InvoicePdfService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class InvoiceController extends Controller
{
    public function __construct(protected InvoicePdfService $pdfService) {}

    public function index(Request $request): View
    {
        $client = $request->user()->clientProfile;

        $invoices = Invoice::where('client_id', optional($client)->id)
            ->search($request->search)
            ->status($request->status)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('client.invoices.index', [
            'invoices' => $invoices,
            'statuses' => Invoice::STATUSES,
        ]);
    }

    public function show(Invoice $invoice): View
    {
        $this->authorize('view', $invoice);

        $invoice->load(['client', 'items', 'payments']);

        return view('client.invoices.show', compact('invoice'));
    }

    public function download(Invoice $invoice): Response
    {
        $this->authorize('view', $invoice);

        return $this->pdfService->make($invoice)
            ->download($this->pdfService->fileName($invoice));
    }
}
