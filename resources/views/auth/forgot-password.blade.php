@extends('layouts.guest')
@section('title', 'Mot de passe oublié')

@section('content')
    <h1 class="h3 fw-bold mb-1">Mot de passe oublié</h1>
    <p class="text-muted-2 mb-4">Indiquez votre email : nous vous enverrons un lien de réinitialisation.</p>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Adresse email</label>
            <div class="input-icon">
                <i class="bi bi-envelope"></i>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control" required autofocus>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100">Envoyer le lien</button>
    </form>

    <p class="text-center text-muted-2 small mt-4 mb-0">
        <a href="{{ route('login') }}"><i class="bi bi-arrow-left me-1"></i>Retour à la connexion</a>
    </p>
@endsection
