@extends('layouts.app')
@section('title', 'Paiements')
@section('page-title', 'Tous les paiements')

@section('content')
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Date</th><th>Facture</th><th>Client</th><th>Mode</th><th>Enregistré par</th><th class="text-end">Montant</th></tr></thead>
                <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td class="text-muted-2">{{ optional($payment->paid_at)->format('d/m/Y') }}</td>
                        <td class="fw-semibold">{{ $payment->invoice->invoice_number ?? '—' }}</td>
                        <td>{{ $payment->invoice->client->company_name ?? '—' }}</td>
                        <td><span class="status status-sent">{{ $payment->methodLabel() }}</span></td>
                        <td class="text-muted-2">{{ $payment->recorder->name ?? '—' }}</td>
                        <td class="text-end tabular fw-semibold">{{ money($payment->amount) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-state"><i class="bi bi-cash-coin d-block mb-2"></i>Aucun paiement enregistré</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $payments->links() }}</div>
@endsection
