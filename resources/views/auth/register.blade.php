@extends('layouts.guest')
@section('title', 'Inscription')

@section('content')
    <h1 class="h3 fw-bold mb-1">Créer un compte</h1>
    <p class="text-muted-2 mb-4">Accédez à votre espace client UBM SARL.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="name">Nom complet ou société</label>
            <div class="input-icon">
                <i class="bi bi-person"></i>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror" required autofocus>
            </div>
            @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="email">Adresse email</label>
            <div class="input-icon">
                <i class="bi bi-envelope"></i>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
            </div>
            @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="phone">Téléphone <span class="text-muted-2 fw-normal">(facultatif)</span></label>
            <div class="input-icon">
                <i class="bi bi-telephone"></i>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}"
                       class="form-control" placeholder="6 XX XX XX XX">
            </div>
        </div>
        <div class="row g-3">
            <div class="col-sm-6 mb-3">
                <label class="form-label" for="password">Mot de passe</label>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="col-sm-6 mb-3">
                <label class="form-label" for="password_confirmation">Confirmation</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="form-control" required autocomplete="new-password">
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100">Créer mon compte</button>
    </form>

    <div class="divider-or">ou</div>
    <a href="{{ route('google.redirect') }}" class="btn-google">
        <i class="bi bi-google"></i> S'inscrire avec Google
    </a>

    <p class="text-center text-muted-2 small mt-4 mb-0">
        Déjà inscrit ? <a href="{{ route('login') }}" class="fw-semibold">Se connecter</a>
    </p>
@endsection
