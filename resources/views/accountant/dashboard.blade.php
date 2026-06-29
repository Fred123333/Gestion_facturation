@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord comptable')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <p class="text-muted-2 mb-0">Vue d'ensemble de votre activité de facturation.</p>
        <a href="{{ route('accountant.invoices.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nouvelle facture</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card stat-card" style="--accent: var(--ubm-accent)">
                <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                <div class="stat-label">Encaissé</div>
                <div class="stat-value tabular" style="font-size:1.15rem;">{{ money($stats['revenue']) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card" style="--accent: var(--ubm-primary)">
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                <div class="stat-label">Factures</div>
                <div class="stat-value">{{ $stats['invoices'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card" style="--accent: var(--ubm-warning)">
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                <div class="stat-label">En attente</div>
                <div class="stat-value">{{ $stats['unpaid'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card" style="--accent: var(--ubm-brand)">
                <div class="stat-icon"><i class="bi bi-people"></i></div>
                <div class="stat-label">Clients</div>
                <div class="stat-value">{{ $stats['clients'] }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Dernières factures</span>
                    <a href="{{ route('accountant.invoices.index') }}" class="small">Tout voir</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Numéro</th><th>Client</th><th>Échéance</th><th>Statut</th><th class="text-end">Total</th></tr></thead>
                        <tbody>
                        @forelse ($recentInvoices as $invoice)
                            <tr>
                                <td><a href="{{ route('accountant.invoices.show', $invoice) }}" class="fw-semibold">{{ $invoice->invoice_number }}</a></td>
                                <td>{{ $invoice->client->company_name ?? '—' }}</td>
                                <td class="text-muted-2">{{ optional($invoice->due_date)->format('d/m/Y') ?? '—' }}</td>
                                <td>@include('partials.status', ['invoice' => $invoice])</td>
                                <td class="text-end tabular">{{ money($invoice->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-state"><i class="bi bi-inbox d-block mb-2"></i>Aucune facture. <a href="{{ route('accountant.invoices.create') }}">Créez la première.</a></td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-4">
            <div class="card h-100">
                <div class="card-header"><i class="bi bi-exclamation-triangle text-danger me-1"></i> Factures en retard</div>
                <div class="card-body p-0">
                    @forelse ($overdue as $invoice)
                        <a href="{{ route('accountant.invoices.show', $invoice) }}" class="d-flex justify-content-between align-items-center px-3 py-3 border-bottom text-decoration-none text-body">
                            <div>
                                <div class="fw-semibold small">{{ $invoice->invoice_number }}</div>
                                <div class="text-muted-2" style="font-size:.78rem;">{{ $invoice->client->company_name ?? '—' }}</div>
                            </div>
                            <span class="tabular fw-semibold">{{ money($invoice->total) }}</span>
                        </a>
                    @empty
                        <div class="empty-state"><i class="bi bi-emoji-smile d-block mb-2"></i>Aucun retard de paiement</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
