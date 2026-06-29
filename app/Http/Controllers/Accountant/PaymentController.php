<?php

namespace App\Http\Controllers\Accountant;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Invoice;
use App\Models\Payment;
use App\Notifications\InvoicePaid;
use App\Notifications\PaymentRecorded;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = Payment::with(['invoice.client', 'recorder'])
            ->when($request->search, fn ($q) => $q->whereHas('invoice',
                fn ($i) => $i->where('invoice_number', 'like', "%{$request->search}%")))
            ->latest('paid_at')
            ->paginate(15)
            ->withQueryString();

        return view('accountant.payments.index', compact('payments'));
    }

    /** Enregistre un paiement sur une facture et met à jour son statut. */
    public function store(StorePaymentRequest $request, Invoice $invoice): RedirectResponse
    {
        $payment = $invoice->payments()->create([
            ...$request->validated(),
            'recorded_by' => $request->user()->id,
        ]);

        // Si le solde est réglé, la facture passe à « payée ».
        if ($invoice->balanceDue() <= 0) {
            $invoice->update(['status' => Invoice::PAID, 'paid_at' => now()]);
            $invoice->client->user?->notify(new InvoicePaid($invoice));
        } else {
            $invoice->client->user?->notify(new PaymentRecorded($payment));
        }

        return back()->with('status', 'Paiement enregistré.');
    }

    public function destroy(Invoice $invoice, Payment $payment): RedirectResponse
    {
        $this->authorize('manage', $invoice);

        $payment->delete();

        // Recalcule le statut après suppression.
        if ($invoice->balanceDue() > 0 && $invoice->status === Invoice::PAID) {
            $invoice->update(['status' => Invoice::UNPAID, 'paid_at' => null]);
        }

        return back()->with('status', 'Paiement supprimé.');
    }
}
