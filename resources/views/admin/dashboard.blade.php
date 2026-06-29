@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord administrateur')

@section('content')
    {{-- Cartes statistiques --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card stat-card" style="--accent: var(--ubm-primary)">
                <div class="stat-icon"><i class="bi bi-people"></i></div>
                <div class="stat-label">Clients</div>
                <div class="stat-value">{{ $stats['clients'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card" style="--accent: var(--ubm-brand)">
                <div class="stat-icon"><i class="bi bi-person-badge"></i></div>
                <div class="stat-label">Comptables</div>
                <div class="stat-value">{{ $stats['accountants'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card" style="--accent: var(--ubm-accent)">
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                <div class="stat-label">Factures</div>
                <div class="stat-value">{{ $stats['invoices'] }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card" style="--accent: var(--ubm-warning)">
                <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                <div class="stat-label">Chiffre d'affaires</div>
                <div class="stat-value tabular" style="font-size:1.15rem;">{{ money($stats['revenue']) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Revenus encaissés</span>
                    <span class="small text-muted-2">12 derniers mois</span>
                </div>
                <div class="card-body"><canvas id="revenueChart" height="140"></canvas></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Factures émises</span>
                    <span class="small text-muted-2">12 derniers mois</span>
                </div>
                <div class="card-body"><canvas id="invoicesChart" height="140"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Dernières factures</span>
                    <a href="{{ route('admin.invoices.index') }}" class="small">Tout voir</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Numéro</th><th>Client</th><th>Statut</th><th class="text-end">Total</th></tr></thead>
                        <tbody>
                        @forelse ($recentInvoices as $invoice)
                            <tr>
                                <td><a href="{{ route('admin.invoices.show', $invoice) }}" class="fw-semibold">{{ $invoice->invoice_number }}</a></td>
                                <td>{{ $invoice->client->company_name ?? '—' }}</td>
                                <td>@include('partials.status', ['invoice' => $invoice])</td>
                                <td class="text-end tabular">{{ money($invoice->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-state"><i class="bi bi-inbox d-block mb-2"></i>Aucune facture pour le moment</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-4">
            <div class="card h-100">
                <div class="card-header">Répartition des factures</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between py-2 border-bottom"><span class="text-muted-2"><i class="bi bi-check-circle text-success me-2"></i>Payées</span><strong>{{ $stats['paid'] }}</strong></div>
                    <div class="d-flex justify-content-between py-2"><span class="text-muted-2"><i class="bi bi-hourglass-split text-warning me-2"></i>En attente / impayées</span><strong>{{ $stats['unpaid'] }}</strong></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush
@push('scripts')
<script>
    const fmt = new Intl.NumberFormat('fr-FR');
    const gridColor = getComputedStyle(document.documentElement).getPropertyValue('--ubm-line');
    const primary = getComputedStyle(document.documentElement).getPropertyValue('--ubm-primary');

    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: @json($revenueByMonth->pluck('label')),
            datasets: [{
                data: @json($revenueByMonth->pluck('value')),
                borderColor: primary, backgroundColor: 'rgba(37,99,235,.12)',
                fill: true, tension: .35, borderWidth: 2, pointRadius: 3,
            }]
        },
        options: {
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => fmt.format(c.parsed.y) + ' FCFA' } } },
            scales: { y: { ticks: { callback: v => fmt.format(v) }, grid: { color: gridColor } }, x: { grid: { display: false } } }
        }
    });

    new Chart(document.getElementById('invoicesChart'), {
        type: 'bar',
        data: {
            labels: @json($invoicesByMonth->pluck('label')),
            datasets: [{ data: @json($invoicesByMonth->pluck('value')), backgroundColor: primary, borderRadius: 6, maxBarThickness: 28 }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }, x: { grid: { display: false } } }
        }
    });
</script>
@endpush
