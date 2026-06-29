@extends('layouts.app')
@section('title', 'Factures')
@section('page-title', 'Mes factures')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <div class="input-icon">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="N° facture, référence, client…">
            </div>
            <select name="status" class="form-select" style="max-width: 190px;" onchange="this.form.submit()">
                <option value="">Tous les statuts</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-soft">Filtrer</button>
        </form>
        <div class="d-flex gap-2">
            <a href="{{ route('accountant.invoices.export', request()->only('search', 'status')) }}" class="btn btn-soft"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
            <a href="{{ route('accountant.invoices.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Nouvelle facture</a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Numéro</th><th>Client</th><th>Émise le</th><th>Échéance</th><th>Statut</th><th class="text-end">Total TTC</th><th></th></tr></thead>
                <tbody>
                @forelse ($invoices as $invoice)
                    <tr>
                        <td class="fw-semibold">{{ $invoice->invoice_number }}</td>
                        <td>{{ $invoice->client->company_name ?? '—' }}</td>
                        <td class="text-muted-2">{{ optional($invoice->issue_date)->format('d/m/Y') }}</td>
                        <td class="text-muted-2">{{ optional($invoice->due_date)->format('d/m/Y') ?? '—' }}</td>
                        <td>@include('partials.status', ['invoice' => $invoice])</td>
                        <td class="text-end tabular">{{ money($invoice->total) }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('accountant.invoices.show', $invoice) }}" class="btn btn-soft btn-sm" title="Détails"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('accountant.invoices.download', $invoice) }}" class="btn btn-soft btn-sm" title="Télécharger PDF"><i class="bi bi-download"></i></a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-state"><i class="bi bi-receipt d-block mb-2"></i>Aucune facture. Créez votre première facture.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $invoices->links() }}</div>
@endsection
