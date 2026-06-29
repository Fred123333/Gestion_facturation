@extends('layouts.app')
@section('title', 'Modifier un utilisateur')
@section('page-title', 'Modifier un utilisateur')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">{{ $user->name }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.users.update', $user) }}">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label class="form-label" for="name">Nom complet</label>
                            <input id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="phone">Téléphone</label>
                                <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="role_id">Rôle</label>
                            <select id="role_id" name="role_id" class="form-select" required>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id) == $role->id)>{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <hr class="soft-divider">
                        <p class="small text-muted-2">Laissez les champs vides pour conserver le mot de passe actuel.</p>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="password">Nouveau mot de passe</label>
                                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="password_confirmation">Confirmation</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary">Enregistrer</button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-soft">Retour</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
