@extends('layouts.guest')
@section('title', 'Vérification de l’email')

@section('content')
    <div class="text-center mb-3">
        <div class="d-inline-grid mb-3" style="width:64px;height:64px;place-items:center;border-radius:16px;background:var(--ubm-primary-050);color:var(--ubm-primary-600);font-size:1.8rem;">
            <i class="bi bi-envelope-check"></i>
        </div>
        <h1 class="h3 fw-bold mb-1">Vérifiez votre email</h1>
        <p class="text-muted-2">Un lien de confirmation vient de vous être envoyé. Cliquez dessus pour activer votre compte.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">Un nouveau lien de vérification a été envoyé.</div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-primary w-100">Renvoyer le lien</button>
    </form>
    <form method="POST" action="{{ route('logout') }}" class="mt-2">
        @csrf
        <button type="submit" class="btn btn-soft w-100">Se déconnecter</button>
    </form>
@endsection
