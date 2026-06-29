@extends('layouts.app')
@section('title', 'Mon profil')
@section('page-title', 'Mon profil')

@section('content')
    <div class="row justify-content-center g-3">
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-header">Informations personnelles</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('client.profile.update') }}">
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
                        <button class="btn btn-brand">Enregistrer</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Changer le mot de passe</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('client.profile.password') }}">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label class="form-label" for="current_password">Mot de passe actuel</label>
                            <input id="current_password" type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="password">Nouveau mot de passe</label>
                                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="password_confirmation">Confirmation</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button class="btn btn-brand">Modifier le mot de passe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
