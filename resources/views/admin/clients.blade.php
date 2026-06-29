@extends('layouts.app')
@section('title', 'Clients')
@section('page-title', 'Tous les clients')

@section('content')
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Raison sociale</th><th>Contact</th><th>Ville</th><th>Comptable</th><th>Statut</th><th class="text-end">Facturé</th></tr></thead>
                <tbody>
                @forelse ($clients as $client)
                    <tr>
                        <td class="fw-semibold">{{ $client->company_name }}</td>
                        <td class="text-muted-2">{{ $client->contact_name ?? '—' }}<br><span style="font-size:.8rem;">{{ $client->email }}</span></td>
                        <td class="text-muted-2">{{ $client->city ?? '—' }}</td>
                        <td class="text-muted-2">{{ $client->accountant->name ?? '—' }}</td>
                        <td>@if($client->is_active)<span class="status status-paid">Actif</span>@else<span class="status status-cancelled">Inactif</span>@endif</td>
                        <td class="text-end tabular">{{ money($client->totalBilled()) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-state"><i class="bi bi-building d-block mb-2"></i>Aucun client</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $clients->links() }}</div>
@endsection
