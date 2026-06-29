@php
    $user = auth()->user();
    $role = $user?->role?->slug;
@endphp
<aside class="sidebar" id="ubmSidebar">
    <div class="sidebar-brand">
        @include('partials.logo', ['variant' => 'full'])
    </div>

    <nav class="sidebar-nav">
        @if ($role === \App\Models\Role::ADMIN)
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Tableau de bord
            </a>
            <div class="sidebar-section">Administration</div>
            <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Utilisateurs
            </a>
            <a href="{{ route('admin.clients.index') }}" class="sidebar-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Clients
            </a>
            <div class="sidebar-section">Activité</div>
            <a href="{{ route('admin.invoices.index') }}" class="sidebar-link {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Factures
            </a>
            <a href="{{ route('admin.payments.index') }}" class="sidebar-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <i class="bi bi-cash-coin"></i> Paiements
            </a>

        @elseif ($role === \App\Models\Role::ACCOUNTANT)
            <a href="{{ route('accountant.dashboard') }}" class="sidebar-link {{ request()->routeIs('accountant.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Tableau de bord
            </a>
            <div class="sidebar-section">Facturation</div>
            <a href="{{ route('accountant.invoices.index') }}" class="sidebar-link {{ request()->routeIs('accountant.invoices.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Factures
            </a>
            <a href="{{ route('accountant.payments.index') }}" class="sidebar-link {{ request()->routeIs('accountant.payments.*') ? 'active' : '' }}">
                <i class="bi bi-cash-coin"></i> Paiements
            </a>
            <div class="sidebar-section">Référentiel</div>
            <a href="{{ route('accountant.clients.index') }}" class="sidebar-link {{ request()->routeIs('accountant.clients.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Clients
            </a>
            <a href="{{ route('accountant.products.index') }}" class="sidebar-link {{ request()->routeIs('accountant.products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i> Produits
            </a>

        @else
            <a href="{{ route('client.dashboard') }}" class="sidebar-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Tableau de bord
            </a>
            <div class="sidebar-section">Mon espace</div>
            <a href="{{ route('client.invoices.index') }}" class="sidebar-link {{ request()->routeIs('client.invoices.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Mes factures
            </a>
            <a href="{{ route('client.profile.edit') }}" class="sidebar-link {{ request()->routeIs('client.profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> Mon profil
            </a>
        @endif
    </nav>

    <div class="sidebar-foot">
        UBM SARL · Douala<br>© {{ date('Y') }} Facturation
    </div>
</aside>
