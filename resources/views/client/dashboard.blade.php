@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('page-title', 'Mon espace')

@section('content')
    <div class="mb-4">
        <h2 class="h4 fw-bold mb-1">Bonjour {{ auth()->user()->name }}</h2>
        <p class="text-muted-2 mb-0">Retrouvez ici vos factures et leur état de paiement.</p>
    </div>

    @unless ($client)
        <div class="alert alert-info">Votre profil client n'est pas encore rattaché à un dossier. Contactez UBM SARL si vous attendez des factures.</div>
    @endunless

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card stat-card" style="--accent: var(--ubm-primary)">
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                <div class="stat-label">Mes factures</div>
                <div class="stat-value">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card" style="--accent: var(--ubm-accent)">
                <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                <div class="stat-label">Payées</div>
                <div class="stat-value">{{ $stats['paid'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card" style="--accent: var(--ubm-warning)">
                <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                <div class="stat-label">À régler</div>
                <div class="stat-value">{{ $stats['unpaid'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card" style="--accent: var(--ubm-danger)">
                <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
                <div class="stat-label">Reste dû</div>
                <div class="stat-value tabular" style="font-size:1.15rem;">{{ money($stats['due']) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Mes dernières factures</span>
            <a href="{{ route('client.invoices.index') }}" class="small">Tout voir</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Numéro</th><th>Date</th><th>Statut</th><th class="text-end">Total</th><th></th></tr></thead>
                <tbody>
                @forelse ($recentInvoices as $invoice)
                    <tr>
                        <td><a href="{{ route('client.invoices.show', $invoice) }}" class="fw-semibold">{{ $invoice->invoice_number }}</a></td>
                        <td class="text-muted-2">{{ optional($invoice->issue_date)->format('d/m/Y') }}</td>
                        <td>@include('partials.status', ['invoice' => $invoice])</td>
                        <td class="text-end tabular">{{ money($invoice->total) }}</td>
                        <td class="text-end">
                            <a href="{{ route('client.invoices.download', $invoice) }}" class="btn btn-soft btn-sm" title="Télécharger le PDF"><i class="bi bi-download"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-state"><i class="bi bi-inbox d-block mb-2"></i>Aucune facture pour le moment</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
