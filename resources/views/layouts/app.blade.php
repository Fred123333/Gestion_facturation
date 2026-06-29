<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tableau de bord') · UBM Facturation</title>

    <link rel="icon" href="{{ asset('logo/ubm-mark.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/ubm.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body>
@php
    $user = auth()->user();
    $unread = $user ? $user->unreadNotifications->count() : 0;
    $initials = collect(explode(' ', $user->name ?? 'U'))->map(fn($p) => mb_substr($p, 0, 1))->take(2)->implode('');
@endphp
<div class="app-shell">
    @include('partials.sidebar')
    <div class="sidebar-backdrop d-none" id="sidebarBackdrop"></div>

    <div class="app-main">
        <header class="topbar">
            <button class="btn btn-soft btn-sm sidebar-toggle" id="sidebarToggle" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            <h1 class="page-title">@yield('page-title', 'Tableau de bord')</h1>

            <div class="ms-auto d-flex align-items-center gap-2">
                {{-- Notifications --}}
                <div class="dropdown">
                    <button class="btn btn-soft position-relative" data-bs-toggle="dropdown" aria-label="Notifications">
                        <i class="bi bi-bell"></i>
                        @if ($unread)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background: var(--ubm-danger); font-size:.62rem;">
                                {{ $unread > 9 ? '9+' : $unread }}
                            </span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-0" style="width: 320px; max-width: 90vw;">
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                            <strong class="small">Notifications</strong>
                            @if ($unread)
                                <form method="POST" action="{{ route('notifications.read-all') }}">@csrf
                                    <button class="btn btn-link btn-sm p-0 text-decoration-none">Tout marquer lu</button>
                                </form>
                            @endif
                        </div>
                        <div style="max-height: 320px; overflow-y:auto;">
                            @forelse ($user->unreadNotifications->take(6) as $note)
                                <a href="{{ route('notifications.index') }}" class="d-block px-3 py-2 border-bottom text-decoration-none small text-body">
                                    <div class="fw-semibold">{{ $note->data['title'] ?? 'Notification' }}</div>
                                    <div class="text-muted-2">{{ \Illuminate\Support\Str::limit($note->data['message'] ?? '', 70) }}</div>
                                    <div class="text-muted-2" style="font-size:.72rem;">{{ $note->created_at->diffForHumans() }}</div>
                                </a>
                            @empty
                                <div class="text-center text-muted-2 small py-4">Aucune notification</div>
                            @endforelse
                        </div>
                        <a href="{{ route('notifications.index') }}" class="d-block text-center small py-2 text-decoration-none">Voir toutes les notifications</a>
                    </div>
                </div>

                {{-- Menu utilisateur --}}
                <div class="dropdown">
                    <button class="btn d-flex align-items-center gap-2 p-1 pe-2" data-bs-toggle="dropdown" style="border:1px solid var(--ubm-line); border-radius: 999px;">
                        <span class="avatar">{{ strtoupper($initials) }}</span>
                        <span class="d-none d-sm-block text-start lh-1">
                            <span class="d-block fw-semibold small">{{ \Illuminate\Support\Str::limit($user->name, 18) }}</span>
                            <span class="d-block text-muted-2" style="font-size:.72rem;">{{ $user->role->name ?? '' }}</span>
                        </span>
                        <i class="bi bi-chevron-down small text-muted-2"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-3 py-2 small text-muted-2">{{ $user->email }}</li>
                        <li><hr class="dropdown-divider"></li>
                        @if ($user->isClient())
                            <li><a class="dropdown-item" href="{{ route('client.profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Mon profil</a></li>
                        @endif
                        <li>
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Se déconnecter</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="app-content">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Sidebar mobile
    const sb = document.getElementById('ubmSidebar');
    const bd = document.getElementById('sidebarBackdrop');
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        sb.classList.add('open'); bd.classList.remove('d-none');
    });
    bd?.addEventListener('click', () => { sb.classList.remove('open'); bd.classList.add('d-none'); });
</script>
<script>
(function () {
    let navigationInterne = false;

    // Tout clic sur un lien du site ou tout envoi de formulaire = navigation interne (on ne déconnecte pas).
    document.addEventListener('click', function (e) {
        const lien = e.target.closest('a');
        if (lien && lien.href && lien.origin === window.location.origin) {
            navigationInterne = true;
        }
    });
    document.addEventListener('submit', function () {
        navigationInterne = true;
    });

    // Quand la page est quittée (fermeture de l'onglet, navigateur, ou départ vers un autre site)
    window.addEventListener('pagehide', function () {
        if (!navigationInterne) {
            const token = document.querySelector('meta[name="csrf-token"]').content;
            const data = new FormData();
            data.append('_token', token);
            // sendBeacon part même si la page se ferme.
            navigator.sendBeacon('{{ route('logout.beacon') }}', data);
        }
    });
})();
</script>
@stack('scripts')
</body>
</html>
