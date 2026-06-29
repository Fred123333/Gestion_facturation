<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Connexion') · UBM Facturation</title>

    <link rel="icon" href="{{ asset('logo/ubm-mark.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/ubm.css') }}" rel="stylesheet">
</head>
<body>
    <div class="auth-wrap">
        <aside class="auth-aside">
            <div>
                @include('partials.logo', ['variant' => 'full'])
            </div>
            <div>
                <p class="quote">La facturation d'UBM SARL, claire et maîtrisée.</p>
                <p class="mt-3 mb-0" style="max-width: 30rem; color:#AFC2E0;">
                    Émettez vos factures, suivez les règlements en FCFA et gardez l'historique
                    de chaque client au même endroit.
                </p>
            </div>
            <div class="d-flex gap-4 small" style="color:#9DB2D6;">
                <span><i class="bi bi-shield-check me-1"></i> Accès sécurisé par rôle</span>
                <span><i class="bi bi-file-earmark-pdf me-1"></i> Factures PDF</span>
            </div>
        </aside>

        <main class="auth-panel">
            <div class="auth-card">
                <div class="d-md-none mb-4 text-center">
                    @include('partials.logo', ['variant' => 'full'])
                </div>
                @include('partials.flash')
                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
