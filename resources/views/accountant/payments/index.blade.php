@extends('layouts.app')
@section('title', 'Paiements')
@section('page-title', 'Paiements reçus')

@section('content')
    <form method="GET" class="input-icon mb-3">
        <i class="bi bi-search"></i>
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="N° de facture…">
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Date</th><th>Facture</th><th>Client</th><th>Mode</th><th>Référence</th><th>Enregistré par</th><th class="text-end">Montant</th></tr></thead>
                <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td class="text-muted-2">{{ optional($payment->paid_at)->format('d/m/Y') }}</td>
                        <td class="fw-semibold">
                            <a href="{{ route('accountant.invoices.show', $payment->invoice) }}" class="text-decoration-none">{{ $payment->invoice->invoice_number ?? '—' }}</a>
                        </td>
                        <td>{{ $payment->invoice->client->company_name ?? '—' }}</td>
                        <td class="text-muted-2">{{ $payment->methodLabel() }}</td>
                        <td class="text-muted-2">{{ $payment->reference ?? '—' }}</td>
                        <td class="text-muted-2">{{ $payment->recorder->name ?? '—' }}</td>
                        <td class="text-end tabular fw-semibold">{{ money($payment->amount) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-state"><i class="bi bi-cash-coin d-block mb-2"></i>Aucun paiement enregistré</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $payments->links() }}</div>
@endsection
