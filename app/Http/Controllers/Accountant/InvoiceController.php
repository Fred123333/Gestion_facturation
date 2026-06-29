<?php

namespace App\Http\Controllers\Accountant;

use App\Exports\InvoicesExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Notifications\InvoiceCreated;
use App\Services\InvoicePdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvoiceController extends Controller
{
    public function __construct(protected InvoicePdfService $pdfService) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Invoice::class);

        $invoices = Invoice::with(['client', 'author'])
            ->search($request->search)
            ->status($request->status)
            ->orderBy($request->sort ?: 'created_at', $request->direction ?: 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('accountant.invoices.index', [
            'invoices' => $invoices,
            'statuses' => Invoice::STATUSES,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Invoice::class);

        return view('accountant.invoices.create', [
            'clients' => Client::where('is_active', true)->orderBy('company_name')->get(),
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
            'nextNumber' => Invoice::generateNumber(),
        ]);
    }

    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $invoice = DB::transaction(function () use ($request) {
            $invoice = Invoice::create([
                'invoice_number' => Invoice::generateNumber(),
                'reference' => $request->reference,
                'client_id' => $request->client_id,
                'created_by' => $request->user()->id,
                'issue_date' => $request->issue_date,
                'due_date' => $request->due_date,
                'status' => $request->status ?: Invoice::DRAFT,
                'notes' => $request->notes,
                'currency' => config('app.currency'),
            ]);

            $this->saveItems($invoice, $request->items);
            $invoice->refresh()->recalculateTotals();

            if ($invoice->status === Invoice::SENT) {
                $invoice->update(['sent_at' => now()]);
                $this->notifyClient($invoice);
            }

            return $invoice;
        });

        return redirect()->route('accountant.invoices.show', $invoice)->with('status', 'Facture créée.');
    }

    public function show(Invoice $invoice): View
    {
        $this->authorize('view', $invoice);

        $invoice->load(['client', 'items.product', 'payments.recorder', 'author']);

        return view('accountant.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice): View
    {
        $this->authorize('update', $invoice);

        $invoice->load('items');

        return view('accountant.invoices.edit', [
            'invoice' => $invoice,
            'clients' => Client::where('is_active', true)->orderBy('company_name')->get(),
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        DB::transaction(function () use ($request, $invoice) {
            $invoice->update([
                'reference' => $request->reference,
                'client_id' => $request->client_id,
                'issue_date' => $request->issue_date,
                'due_date' => $request->due_date,
                'notes' => $request->notes,
            ]);

            $invoice->items()->delete();
            $this->saveItems($invoice, $request->items);
            $invoice->refresh()->recalculateTotals();
        });

        return redirect()->route('accountant.invoices.show', $invoice)->with('status', 'Facture mise à jour.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $this->authorize('delete', $invoice);

        $invoice->delete();

        return redirect()->route('accountant.invoices.index')->with('status', 'Facture supprimée.');
    }

    /* ---------------------------------------------------------------------
     |  Transitions de statut
     | -------------------------------------------------------------------- */

    public function send(Invoice $invoice): RedirectResponse
    {
        $this->authorize('manage', $invoice);

        $invoice->update(['status' => Invoice::SENT, 'sent_at' => now()]);
        $this->notifyClient($invoice);

        return back()->with('status', 'Facture envoyée au client.');
    }

    public function cancel(Invoice $invoice): RedirectResponse
    {
        $this->authorize('manage', $invoice);

        $invoice->update(['status' => Invoice::CANCELLED]);

        return back()->with('status', 'Facture annulée.');
    }

    public function markPaid(Invoice $invoice): RedirectResponse
    {
        $this->authorize('manage', $invoice);

        $invoice->update(['status' => Invoice::PAID, 'paid_at' => now()]);

        return back()->with('status', 'Facture marquée comme payée.');
    }

    public function markUnpaid(Invoice $invoice): RedirectResponse
    {
        $this->authorize('manage', $invoice);

        $invoice->update(['status' => Invoice::UNPAID, 'paid_at' => null]);

        return back()->with('status', 'Facture marquée comme impayée.');
    }

    /* ---------------------------------------------------------------------
     |  Export / impression / e-mail
     | -------------------------------------------------------------------- */

    public function pdf(Invoice $invoice): Response
    {
        $this->authorize('view', $invoice);

        return $this->pdfService->make($invoice)
            ->stream($this->pdfService->fileName($invoice));
    }

    public function download(Invoice $invoice): Response
    {
        $this->authorize('view', $invoice);

        return $this->pdfService->make($invoice)
            ->download($this->pdfService->fileName($invoice));
    }

    public function email(Invoice $invoice): RedirectResponse
    {
        $this->authorize('manage', $invoice);

        $recipient = $invoice->client->user ?? $invoice->client;

        if (! $recipient || ! ($recipient->email)) {
            return back()->withErrors(['email' => 'Ce client n’a pas d’adresse e-mail.']);
        }

        // Notifie le compte portail s'il existe, sinon envoie à l'adresse de la fiche.
        if ($invoice->client->user) {
            $invoice->client->user->notify(new InvoiceCreated($invoice));
        } else {
            \Illuminate\Support\Facades\Notification::route('mail', $invoice->client->email)
                ->notify(new InvoiceCreated($invoice));
        }

        return back()->with('status', 'Facture envoyée par e-mail.');
    }

    public function export(Request $request): BinaryFileResponse
    {
        $invoices = Invoice::with('client')
            ->search($request->search)
            ->status($request->status)
            ->latest()
            ->get();

        return Excel::download(new InvoicesExport($invoices), 'factures-'.now()->format('Y-m-d').'.xlsx');
    }

    /* ---------------------------------------------------------------------
     |  Helpers privés
     | -------------------------------------------------------------------- */

    /** Enregistre les lignes d'une facture avec leurs montants calculés. */
    protected function saveItems(Invoice $invoice, array $items): void
    {
        foreach ($items as $row) {
            $amounts = InvoiceItem::compute(
                (float) $row['quantity'],
                (float) $row['unit_price'],
                (float) $row['vat_rate'],
                (float) ($row['discount_rate'] ?? 0),
            );

            $invoice->items()->create([
                'product_id' => $row['product_id'] ?? null,
                'description' => $row['description'],
                'quantity' => $row['quantity'],
                'unit_price' => $row['unit_price'],
                'vat_rate' => $row['vat_rate'],
                'discount_rate' => $row['discount_rate'] ?? 0,
                'line_subtotal' => $amounts['line_subtotal'],
                'line_total' => $amounts['line_total'],
            ]);
        }
    }

    protected function notifyClient(Invoice $invoice): void
    {
        $invoice->client->user?->notify(new InvoiceCreated($invoice));
    }
}
