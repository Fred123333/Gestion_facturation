@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('page-title', 'Utilisateurs')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <div class="input-icon">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nom ou email…">
            </div>
            <select name="role" class="form-select" style="max-width: 180px;" onchange="this.form.submit()">
                <option value="">Tous les rôles</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->slug }}" @selected(request('role') === $role->slug)>{{ $role->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-soft">Filtrer</button>
        </form>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nouvel utilisateur</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar">{{ strtoupper(mb_substr($u->name,0,1)) }}</span>
                                <span class="fw-semibold">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td class="text-muted-2">{{ $u->email }}</td>
                        <td><span class="status status-sent">{{ $u->role->name ?? '—' }}</span></td>
                        <td>
                            @if ($u->is_active)
                                <span class="status status-paid">Actif</span>
                            @else
                                <span class="status status-cancelled">Désactivé</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-soft btn-sm" title="Modifier"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.users.toggle', $u) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-soft btn-sm" title="{{ $u->is_active ? 'Désactiver' : 'Réactiver' }}">
                                        <i class="bi {{ $u->is_active ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                    </button>
                                </form>
                                @if ($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-soft btn-sm text-danger" title="Supprimer"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-state"><i class="bi bi-people d-block mb-2"></i>Aucun utilisateur trouvé</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
@endsection
