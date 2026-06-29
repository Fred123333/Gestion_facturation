<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UBM Facturation — Gestion de facturation pour UBM SARL</title>
    <meta name="description" content="Application de facturation d'UBM SARL : devis, factures PDF, suivi des paiements en FCFA et espace client sécurisé.">

    <link rel="icon" href="{{ asset('logo/ubm-mark.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/ubm.css') }}" rel="stylesheet">
</head>
<body>

<!-- Navigation -->
<header class="lp-nav">
    <div class="container">
        
        <nav class="lp-nav-links d-none d-lg-flex">
            <a href="#fonctionnalites">Fonctionnalités</a>
            <a href="#avantages">Avantages</a>
            <a href="#temoignages">Témoignages</a>
            <a href="#faq">FAQ</a>
            <a href="#contact">Contact</a>
        </nav>
        <div class="ms-auto d-flex align-items-center gap-2">
            <button class="theme-btn" id="themeToggle" aria-label="Changer de thème"><i class="bi bi-moon-stars"></i></button>
            <a href="{{ route('login') }}" class="btn btn-soft d-none d-sm-inline-flex">Se connecter</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Créer un compte</a>
        </div>
    </div>
</header>

<!-- Hero -->
<section class="lp-hero">
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="lp-eyebrow"><i class="bi bi-geo-alt"></i> UBM SARL · Douala, Cameroun</span>
                <h1>La facturation d'UBM SARL, <span class="accent">simple et sous contrôle</span>.</h1>
                <p class="lead">Établissez vos factures, suivez les règlements en FCFA et donnez à chaque
                    client un espace pour consulter et télécharger ses documents. Le tout au même endroit.</p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Démarrer maintenant</a>
                    <a href="#fonctionnalites" class="btn btn-outline-primary btn-lg">Découvrir l'outil</a>
                </div>
                <div class="d-flex flex-wrap gap-4 mt-4 small text-muted-2">
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i> Factures PDF prêtes à envoyer</span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i> Accès séparés par rôle</span>
                </div>
            </div>
            <div class="col-lg-6">
                <!-- Aperçu de facture (élément signature) -->
                <div class="invoice-preview">
                    <div class="ip-head">
                        <div>
                            <div class="fw-bold mt-2" style="font-family:'Sora',sans-serif;">Facture FAC-{{ date('Y') }}-0042</div>
                            <div class="small text-muted-2">Émise le {{ now()->format('d/m/Y') }}</div>
                        </div>
                        <span class="status status-paid">Payée</span>
                    </div>
                    <div class="ip-row"><span>Étoile du Sud SARL</span><span>Douala</span></div>
                    <div class="ip-row"><span>Développement application web × 3</span><span class="tabular">450 000</span></div>
                    <div class="ip-row"><span>Hébergement annuel × 1</span><span class="tabular">120 000</span></div>
                    <div class="ip-row"><span>Remise commerciale</span><span class="tabular">− 30 000</span></div>
                    <div class="ip-row"><span>TVA 19,25 %</span><span class="tabular">102 097</span></div>
                    <div class="ip-total"><span>Total TTC</span><span class="tabular">642 097 FCFA</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Présentation -->
<section class="lp-section" id="presentation">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <span class="lp-section-eyebrow">L'application</span>
                <h2>Un outil pensé pour le quotidien d'UBM SARL</h2>
                <p class="section-intro">Plus de classeurs Excel éparpillés ni de factures introuvables.
                    UBM Facturation rassemble vos clients, vos produits, vos factures et vos paiements
                    dans une interface claire, accessible depuis un navigateur.</p>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-sm-4"><div class="card stat-card" style="--accent: var(--ubm-primary)"><div class="stat-label">Factures</div><div class="stat-value">Centralisés</div></div></div>
                    <div class="col-sm-4"><div class="card stat-card" style="--accent: var(--ubm-accent)"><div class="stat-label">Paiements</div><div class="stat-value">Suivis</div></div></div>
                    <div class="col-sm-4"><div class="card stat-card" style="--accent: var(--ubm-warning)"><div class="stat-label">Clients</div><div class="stat-value">Autonomes</div></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fonctionnalités -->
<section class="lp-section" id="fonctionnalites" style="background: var(--ubm-surface); border-block: 1px solid var(--ubm-line);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="lp-section-eyebrow">Fonctionnalités</span>
            <h2>Tout le cycle de facturation</h2>
            <p class="section-intro mx-auto">De la création d'une facture jusqu'à son encaissement,
                chaque étape est prise en charge.</p>
        </div>
        <div class="row g-3">
            @php
                $features = [
                    ['bi-receipt', 'Factures détaillées', "Produits, quantités, TVA et remises. Le numéro et les totaux se calculent automatiquement."],
                    ['bi-file-earmark-pdf', 'PDF et envoi par email', "Générez un PDF à l'image d'UBM SARL et transmettez-le au client en un clic."],
                    ['bi-cash-coin', 'Suivi des paiements', "Enregistrez chaque règlement, partiel ou total, avec son mode et sa référence."],
                    ['bi-people', 'Gestion des rôles', "Administrateur, comptable et client : chacun accède à ce qui le concerne."],
                    ['bi-bell', 'Notifications', "Le client est prévenu à l'émission d'une facture, à un paiement ou un retard."],
                    ['bi-search', 'Recherche et filtres', "Retrouvez une facture par client, statut ou période, avec tri et pagination."],
                    ['bi-bar-chart', 'Statistiques', "Chiffre d'affaires, factures payées ou impayées, revenus mois par mois."],
                    ['bi-shield-check', 'Sécurité', "Authentification, contrôle d'accès par rôle et protection des données."],
                ];
            @endphp
            @foreach ($features as [$icon, $title, $text])
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card">
                        <div class="fc-icon"><i class="bi {{ $icon }}"></i></div>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Avantages -->
<section class="lp-section" id="avantages">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <span class="lp-section-eyebrow">Pourquoi l'adopter</span>
                <h2>Du temps gagné, des comptes au clair</h2>
                <p class="section-intro">Les tâches répétitives sont automatisées pour que l'équipe
                    se concentre sur l'essentiel : la relation client et le recouvrement.</p>
                <a href="{{ route('register') }}" class="btn btn-primary mt-2">Créer mon compte</a>
            </div>
            <div class="col-lg-7">
                @php
                    $advantages = [
                        ['Numérotation fiable', "Chaque facture reçoit un numéro unique au format FAC-AAAA-0001, sans risque de doublon."],
                        ['Montants justes', "Sous-total, remise, TVA à 19,25 % et total TTC sont recalculés à chaque modification."],
                        ['Espace client dédié', "Le client consulte et télécharge ses factures lui-même, sans solliciter le comptable."],
                        ['Historique conservé', "Toutes les factures et tous les paiements restent accessibles et exportables."],
                    ];
                @endphp
                @foreach ($advantages as $i => [$title, $text])
                    <div class="advantage-row mb-4">
                        <div class="ar-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</div>
                        <div>
                            <h3 class="h6 fw-semibold mb-1">{{ $title }}</h3>
                            <p class="text-muted-2 mb-0">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Témoignages -->
<section class="lp-section" id="temoignages" style="background: var(--ubm-surface); border-block: 1px solid var(--ubm-line);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="lp-section-eyebrow">Témoignages</span>
            <h2>Ce qu'en disent les utilisateurs</h2>
        </div>
        <div class="row g-3">
            @php
                $testimonials = [
                    ['« Nos factures partent le jour même. Je n\'ai plus à reprendre les calculs à la main. »', 'Léonie A.', 'Comptable, UBM SARL'],
                    ['« Je télécharge mes factures quand je veux, c\'est beaucoup plus pratique pour ma compta. »', 'Patrick N.', 'Client'],
                    ['« La vue d\'ensemble du chiffre d\'affaires nous aide vraiment à suivre l\'activité. »', 'Serge M.', 'Direction'],
                ];
            @endphp
            @foreach ($testimonials as [$quote, $author, $role])
                <div class="col-md-4">
                    <div class="card testimonial">
                        <div class="t-stars">@for($s=0;$s<5;$s++)<i class="bi bi-star-fill"></i>@endfor</div>
                        <p>{{ $quote }}</p>
                        <div class="t-author">
                            <span class="avatar">{{ mb_substr($author, 0, 1) }}</span>
                            <div class="lh-1">
                                <div class="fw-semibold small">{{ $author }}</div>
                                <div class="text-muted-2" style="font-size:.78rem;">{{ $role }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="lp-section" id="faq">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <span class="lp-section-eyebrow">FAQ</span>
                <h2>Questions fréquentes</h2>
                <p class="section-intro">Une autre question ? Écrivez-nous, la section contact est juste en dessous.</p>
            </div>
            <div class="col-lg-8">
                @php
                    $faqs = [
                        ['Qui peut créer une facture ?', "Seuls les comptables créent et modifient les factures. Les clients y accèdent en lecture seule, l'administrateur supervise l'ensemble."],
                        ['Dans quelle devise sont les factures ?', "Les montants sont exprimés en francs CFA (FCFA), avec une TVA paramétrée à 19,25 % par défaut."],
                        ['Le client reçoit-il sa facture par email ?', "Oui. Le comptable peut envoyer la facture en PDF par email, et le client la retrouve aussi dans son espace."],
                        ['Peut-on remplacer le logo par celui d\'UBM SARL ?', "Bien sûr. Le logo est un fichier unique à remplacer dans le dossier prévu ; il se met à jour partout automatiquement."],
                        ['Les données sont-elles protégées ?', "L'accès est contrôlé par authentification et par rôle. Chaque utilisateur ne voit que les informations qui le concernent."],
                    ];
                @endphp
                @foreach ($faqs as [$q, $a])
                    <details class="faq-item">
                        <summary>{{ $q }} <i class="bi bi-chevron-down"></i></summary>
                        <div class="faq-body">{{ $a }}</div>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Contact + CTA -->
<section class="lp-section" id="contact">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-4"><div class="card contact-card"><div class="ci"><i class="bi bi-geo-alt"></i></div><div><div class="fw-semibold">Adresse</div><div class="text-muted-2 small">Douala, Littoral — Cameroun</div></div></div></div>
            <div class="col-md-4"><div class="card contact-card"><div class="ci"><i class="bi bi-envelope"></i></div><div><div class="fw-semibold">Email</div><div class="text-muted-2 small">facturation@ubm-sarl.cm</div></div></div></div>
            <div class="col-md-4"><div class="card contact-card"><div class="ci"><i class="bi bi-telephone"></i></div><div><div class="fw-semibold">Téléphone</div><div class="text-muted-2 small">+237 6 XX XX XX XX</div></div></div></div>
        </div>
        <div class="lp-cta">
            <h2>Prêt à reprendre la main sur votre facturation ?</h2>
            <p class="mb-4" style="color:#C7D5EE;">Créez votre compte et émettez votre première facture en quelques minutes.</p>
            <div class="d-flex justify-content-center gap-2 position-relative" style="z-index:1;">
                <a href="{{ route('register') }}" class="btn btn-light btn-lg fw-semibold">Créer un compte</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">Se connecter</a>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="lp-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <p class="mt-3 small" style="max-width:24rem;">Application de gestion de facturation d'UBM SARL.
                    Factures, paiements et suivi client en un seul endroit.</p>
            </div>
            <div class="col-6 col-lg-3">
                <div class="fw-semibold mb-2 small text-uppercase" style="letter-spacing:.05em;">Navigation</div>
                <div class="d-flex flex-column gap-2 small">
                    <a href="#fonctionnalites">Fonctionnalités</a>
                    <a href="#avantages">Avantages</a>
                    <a href="#faq">FAQ</a>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="fw-semibold mb-2 small text-uppercase" style="letter-spacing:.05em;">Accès</div>
                <div class="d-flex flex-column gap-2 small">
                    <a href="{{ route('login') }}">Se connecter</a>
                    <a href="{{ route('register') }}">Créer un compte</a>
                    <a href="mailto:facturation@ubm-sarl.cm">Nous écrire</a>
                </div>
            </div>
        </div>
        <hr class="soft-divider">
        <div class="d-flex flex-wrap justify-content-between gap-2 small text-muted-2">
            <span>© {{ date('Y') }} UBM SARL — Tous droits réservés.</span>
            <span>Conçu à Douala, Cameroun.</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Mode sombre — préférence mémorisée
    (function () {
        const root = document.documentElement;
        const btn = document.getElementById('themeToggle');
        const icon = btn.querySelector('i');
        const saved = localStorage.getItem('ubm-theme')
            || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        apply(saved);
        btn.addEventListener('click', () => {
            apply(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark');
        });
        function apply(theme) {
            root.setAttribute('data-theme', theme);
            localStorage.setItem('ubm-theme', theme);
            icon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
        }
    })();
</script>
</body>
</html>
