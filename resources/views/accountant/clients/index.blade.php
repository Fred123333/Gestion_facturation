@extends('layouts.app')
@section('title', 'Clients')
@section('page-title', 'Mes clients')

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <form method="GET" class="input-icon">
            <i class="bi bi-search"></i>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Rechercher un client…">
        </form>
        <a href="{{ route('accountant.clients.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i>Nouveau client</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Raison sociale</th><th>Contact</th><th>Ville</th><th>Portail</th><th>Statut</th><th class="text-end">Facturé</th><th></th></tr></thead>
                <tbody>
                @forelse ($clients as $client)
                    <tr>
                        <td class="fw-semibold">{{ $client->company_name }}</td>
                        <td class="text-muted-2">
                            {{ $client->contact_name ?? '—' }}
                            @if ($client->email)<br><span style="font-size:.8rem;">{{ $client->email }}</span>@endif
                        </td>
                        <td class="text-muted-2">{{ $client->city ?? '—' }}</td>
                        <td>
                            @if ($client->user_id)
                                <span class="status status-paid"><i class="bi bi-person-check me-1"></i>Actif</span>
                            @else
                                <span class="text-muted-2 small">—</span>
                            @endif
                        </td>
                        <td>@if($client->is_active)<span class="status status-sent">Actif</span>@else<span class="status status-cancelled">Inactif</span>@endif</td>
                        <td class="text-end tabular">{{ money($client->totalBilled()) }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('accountant.clients.edit', $client) }}" class="btn btn-soft btn-sm" title="Modifier"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('accountant.clients.toggle', $client) }}" onsubmit="return confirm('Changer le statut de ce client ?')">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-soft btn-sm" title="{{ $client->is_active ? 'Désactiver' : 'Activer' }}">
                                        <i class="bi bi-{{ $client->is_active ? 'toggle-on' : 'toggle-off' }}"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('accountant.clients.destroy', $client) }}" onsubmit="return confirm('Supprimer définitivement ce client ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-soft btn-sm text-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-state"><i class="bi bi-building d-block mb-2"></i>Aucun client pour l’instant. Créez votre premier client.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $clients->links() }}</div>
@endsection
