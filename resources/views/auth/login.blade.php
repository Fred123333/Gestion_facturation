@extends('layouts.guest')
@section('title', 'Connexion')

@section('content')
    <h1 class="h3 fw-bold mb-1">Bon retour</h1>
    <p class="text-muted-2 mb-4">Connectez-vous pour accéder à votre espace.</p>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Adresse email</label>
            <div class="input-icon">
                <i class="bi bi-envelope"></i>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="vous@exemple.cm" required autofocus autocomplete="email">
            </div>
        </div>
        <div class="mb-3">
            <div class="d-flex justify-content-between">
                <label class="form-label" for="password">Mot de passe</label>
                <a href="{{ route('password.request') }}" class="small">Mot de passe oublié ?</a>
            </div>
            <div class="input-icon">
                <i class="bi bi-lock"></i>
                <input id="password" type="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="••••••••" required autocomplete="current-password">
            </div>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Se souvenir de moi</label>
        </div>
        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
    </form>

    <div class="divider-or">ou</div>
    <a href="{{ route('google.redirect') }}" class="btn-google">
        <i class="bi bi-google"></i> Continuer avec Google
    </a>

    <p class="text-center text-muted-2 small mt-4 mb-0">
        Pas encore de compte ? <a href="{{ route('register') }}" class="fw-semibold">Créer un compte</a>
    </p>
@endsection
