# UBM Facturation

Application web de facturation développée pour **UBM SARL** (Douala, Cameroun).
Elle permet de gérer les clients, les produits/prestations, d'émettre des factures
professionnelles (PDF + e-mail), de suivre les paiements et d'offrir à chaque client
un espace personnel pour consulter ses factures.

Montants en **francs CFA (XAF / FCFA)**, fuseau **Africa/Douala**, interface en **français**,
TVA par défaut **19,25 %**.

---

## Sommaire

1. [Présentation & objectifs](#présentation--objectifs)
2. [Fonctionnalités](#fonctionnalités)
3. [Rôles & accès](#rôles--accès)
4. [Technologies](#technologies)
5. [Architecture](#architecture)
6. [Structure des dossiers](#structure-des-dossiers)
7. [Base de données](#base-de-données)
8. [Installation pas à pas](#installation-pas-à-pas)
9. [Configuration (.env)](#configuration-env)
10. [Comptes de démonstration](#comptes-de-démonstration)
11. [Règles de gestion](#règles-de-gestion)
12. [Personnalisation (logo & couleurs)](#personnalisation-logo--couleurs)
13. [Connexion Google (OAuth)](#connexion-google-oauth)
14. [Sécurité](#sécurité)
15. [Captures d'écran](#captures-décran)
16. [Maintenance & tâches planifiées](#maintenance--tâches-planifiées)
17. [Améliorations futures](#améliorations-futures)

---

## Présentation & objectifs

UBM Facturation centralise le cycle de facturation d'une PME :

- Constituer un fichier clients et un catalogue de prestations.
- Établir des factures numérotées automatiquement, avec calcul du HT, des remises,
  de la TVA et du TTC.
- Générer un PDF propre et l'envoyer au client par e-mail.
- Enregistrer les paiements (espèces, virement, Mobile Money, carte, chèque) et suivre
  le solde restant dû.
- Donner au client un accès en lecture seule à ses propres factures.

L'objectif : un outil sobre, rapide à prendre en main, et facilement personnalisable
à l'identité visuelle de l'entreprise.

---

## Fonctionnalités

- **Page d'accueil** publique : présentation, fonctionnalités, avantages, témoignages,
  FAQ, contact, et **mode sombre**.
- **Authentification complète** : inscription, connexion, déconnexion, mot de passe oublié,
  vérification d'e-mail, et **connexion Google** (Laravel Socialite).
- **Gestion des clients** (comptable) : création, modification, activation/désactivation,
  avec option de création d'un accès au portail.
- **Catalogue produits / prestations** réutilisables dans les factures.
- **Factures** : création avec lignes dynamiques (ajout/suppression de lignes, calcul des
  totaux en direct, pré-remplissage depuis un produit), édition, suppression, changement de
  statut (brouillon, envoyée, payée, impayée, annulée), **export PDF**, **impression**,
  **envoi par e-mail**, **export Excel** de la liste.
- **Paiements** : enregistrement partiel ou total, mise à jour automatique du statut de la
  facture, historique.
- **Notifications** in-app et par e-mail (nouvelle facture, paiement reçu, facture en retard).
- **Recherche, filtres, tri et pagination** sur les listes.
- **Tableaux de bord** dédiés par rôle (avec graphiques côté administrateur).
- **Espace client** en lecture seule + gestion du profil et du mot de passe.

---

## Rôles & accès

| Rôle | Accès |
|------|-------|
| **Administrateur** | Supervision globale : utilisateurs, toutes les factures, tous les clients, tous les paiements, statistiques. |
| **Comptable** | Cœur métier : ses clients, ses produits, ses factures et les paiements associés. |
| **Client** | Espace personnel en lecture seule : ses factures, téléchargement PDF, profil. |

Le contrôle d'accès s'appuie sur un middleware de rôle (`role:`), un middleware de compte
actif (`active`) et des **Policies** Laravel par ressource.

---

## Technologies

- **Laravel 12** (PHP 8.2+)
- **Blade** pour les vues
- **MySQL** (ou MariaDB)
- **Bootstrap 5** + CSS personnalisé (variables CSS) — chargé via CDN, aucune compilation
  obligatoire
- **Laravel Socialite** (connexion Google)
- **barryvdh/laravel-dompdf** (génération PDF)
- **maatwebsite/excel** (export Excel)
- Eloquent, migrations, seeders, factories, Form Requests, Policies, Notifications

---

## Architecture

Application **MVC** classique Laravel :

- **Models** (`app/Models`) : Role, User, Client, Product, Invoice, InvoiceItem, Payment.
- **Controllers** organisés par espace : `Auth/`, `Admin/`, `Accountant/`, `Client/`.
- **Form Requests** (`app/Http/Requests`) pour la validation.
- **Policies** (`app/Policies`) pour les autorisations.
- **Middleware** (`RoleMiddleware`, `EnsureUserIsActive`).
- **Services** (`InvoicePdfService`) et **Notifications**.
- Routes scindées par rôle : `routes/admin.php`, `routes/accountant.php`, `routes/client.php`,
  plus `routes/web.php` (public + auth) et `routes/console.php`.

---

## Structure des dossiers

```
ubm-facturation/
├── app/
│   ├── Exports/            Export Excel des factures
│   ├── Http/
│   │   ├── Controllers/    Admin / Accountant / Client / Auth
│   │   ├── Middleware/      RoleMiddleware, EnsureUserIsActive
│   │   └── Requests/        Validation (Store*/Update*)
│   ├── Models/             Eloquent
│   ├── Notifications/      InvoiceCreated, InvoicePaid, ...
│   ├── Policies/           Autorisations par ressource
│   ├── Services/           InvoicePdfService
│   └── Support/            helpers.php (fonction money())
├── config/
├── database/
│   ├── factories/          Données de test
│   ├── migrations/         Schéma de la base
│   └── seeders/            Jeu de démonstration
├── public/
│   ├── css/ubm.css         Feuille de styles principale (design system)
│   └── logo/               ubm-logo.svg + ubm-mark.svg (remplaçables)
├── resources/views/
│   ├── landing.blade.php   Page d'accueil
│   ├── auth/               Connexion, inscription, mot de passe...
│   ├── layouts/            guest (auth) + app (tableau de bord)
│   ├── partials/           sidebar, logo, flash, status
│   ├── admin/ accountant/ client/   Vues par rôle
│   └── invoices/pdf.blade.php        Gabarit PDF
├── routes/                 web, admin, accountant, client, console
└── README.md
```

---

## Base de données

Tables principales et relations :

- **roles** — `admin`, `comptable`, `client`.
- **users** — `role_id` → roles. Champs : name, email, password (nullable pour Google),
  role_id, is_active, phone, google_id, avatar.
- **clients** — `user_id` (accès portail, nullable) → users, `accountant_id` → users.
  Champs : company_name, contact_name, email, phone, address, city, country, tax_number, is_active.
- **products** — `accountant_id` → users. Champs : name, reference, description, unit_price,
  default_vat_rate, unit, is_active.
- **invoices** — `client_id` → clients, `created_by` → users. Champs : invoice_number (unique),
  reference, issue_date, due_date, status, notes, subtotal, discount_total, vat_total, total,
  currency, sent_at, paid_at.
- **invoice_items** — `invoice_id` → invoices, `product_id` → products (nullable).
  Champs : description, quantity, unit_price, vat_rate, discount_rate, line_subtotal, line_total.
- **payments** — `invoice_id` → invoices, `recorded_by` → users. Champs : amount, paid_at,
  method, reference, notes.
- **notifications** — notifications Laravel (table standard).

Relations clés : un **client** a plusieurs **factures** ; une **facture** a plusieurs **lignes**
et plusieurs **paiements** ; un **comptable** gère plusieurs **clients** et **produits**.

---

## Installation pas à pas

> Prérequis : PHP 8.2+, Composer, Node.js (optionnel), MySQL/MariaDB.

```bash
# 1. Installer les dépendances PHP
composer install

# 2. (Optionnel) Installer et compiler les assets front
#    L'interface fonctionne sans cette étape (Bootstrap via CDN).
npm install
npm run build

# 3. Préparer l'environnement
cp .env.example .env
php artisan key:generate

# 4. Configurer la base de données dans .env (voir section suivante),
#    puis créer le schéma et charger le jeu de démonstration
php artisan migrate --seed

# 5. Lien symbolique pour le stockage public (avatars, etc.)
php artisan storage:link

# 6. Lancer le serveur de développement
php artisan serve
```

L'application est alors disponible sur `http://127.0.0.1:8000`.

> **Note importante** : ce dépôt ne contient pas le dossier `vendor/`.
> Il faut impérativement exécuter `composer install` avant le premier lancement.

---

## Configuration (.env)

Extrait des variables à renseigner :

```dotenv
APP_NAME="UBM Facturation"
APP_URL=http://127.0.0.1:8000
APP_LOCALE=fr
APP_TIMEZONE=Africa/Douala
APP_CURRENCY=XAF

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ubm_facturation
DB_USERNAME=root
DB_PASSWORD=

# E-mails : "log" écrit les messages dans storage/logs (pratique en dev).
# Passez à smtp avec vos identifiants en production.
MAIL_MAILER=log

# Connexion Google (voir section dédiée)
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

---

## Comptes de démonstration

Après `php artisan migrate --seed`, trois comptes sont disponibles
(mot de passe identique pour tous : **`password`**) :

| Rôle | E-mail | Mot de passe |
|------|--------|--------------|
| Administrateur | `admin@ubm-sarl.cm` | `password` |
| Comptable | `comptable@ubm-sarl.cm` | `password` |
| Client | `client@example.cm` | `password` |

Un second comptable (`comptable2@ubm-sarl.cm`) et plusieurs clients/factures de démonstration
sont également créés.

> Pensez à modifier ces comptes (ou à les supprimer) avant toute mise en production.

---

## Règles de gestion

- **Numérotation des factures** : format `FAC-AAAA-0001`, incrémenté par année.
  Le compteur **repart à 1 chaque nouvelle année**.
- **TVA** : 19,25 % par défaut (modifiable ligne par ligne et par produit).
- **Calcul d'une ligne** : `HT = quantité × prix unitaire − remise` ; `TVA = HT × taux` ;
  `TTC = HT + TVA`.
- **Totaux facture** : somme des lignes, recalculée automatiquement à chaque enregistrement.
- **Statut « payée »** : appliqué automatiquement dès que le total des paiements couvre le TTC.
- **Devise** : francs CFA (FCFA), affichés via la fonction utilitaire `money()`.

---

## Personnalisation (logo & couleurs)

Aucun logo officiel n'est inclus : un **logo placeholder** sobre est fourni.

- **Remplacer le logo** : écrasez simplement les fichiers
  `public/logo/ubm-logo.svg` (logo complet) et `public/logo/ubm-mark.svg` (monogramme)
  par vos propres fichiers, en conservant les mêmes noms. Ils apparaissent sur la page
  d'accueil, les pages de connexion, la barre latérale et le pied de page.
- **Changer les couleurs** : toute la palette est définie en variables CSS au début de
  `public/css/ubm.css` (`--ubm-brand`, `--ubm-primary`, `--ubm-accent`, etc.).
  Modifiez ces valeurs pour rhabiller toute l'application d'un coup.

---

## Connexion Google (OAuth)

1. Créez un projet sur [Google Cloud Console](https://console.cloud.google.com/).
2. Configurez l'écran de consentement OAuth.
3. Créez des identifiants **OAuth 2.0** de type « Application Web ».
4. Ajoutez l'URI de redirection autorisée :
   `http://127.0.0.1:8000/auth/google/callback` (adaptez à votre domaine).
5. Renseignez `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` et `GOOGLE_REDIRECT_URI` dans `.env`.

Le bouton « Continuer avec Google » apparaît alors sur les pages de connexion et d'inscription.

---

## Sécurité

- Protection **CSRF** sur tous les formulaires.
- Échappement Blade systématique contre les **failles XSS**.
- **Policies** + **middleware de rôle** pour cloisonner les accès.
- Middleware **compte actif** : un utilisateur désactivé ne peut plus se connecter.
- Mots de passe hachés (bcrypt), vérification d'e-mail.
- Validation centralisée via les **Form Requests**.

---

## Captures d'écran

Placez vos captures dans un dossier `docs/screenshots/` puis référencez-les ici :

- `docs/screenshots/accueil.png` — Page d'accueil
- `docs/screenshots/connexion.png` — Connexion
- `docs/screenshots/dashboard-admin.png` — Tableau de bord administrateur
- `docs/screenshots/facture.png` — Détail d'une facture
- `docs/screenshots/facture-pdf.png` — Facture au format PDF

---

## Maintenance & tâches planifiées

Une commande marque automatiquement les factures échoues comme **en retard** :

```bash
php artisan invoices:mark-overdue
```

Elle est planifiée chaque jour à 02 h 00 (`routes/console.php`). Pour l'activer en production,
ajoutez le planificateur Laravel au cron du serveur :

```cron
* * * * * cd /chemin/vers/ubm-facturation && php artisan schedule:run >> /dev/null 2>&1
```

---

## Améliorations futures

- Devis convertibles en factures.
- Factures récurrentes / abonnements.
- Relances automatiques d'impayés.
- Intégration de paiements Mobile Money en ligne.
- Tableau de bord analytique enrichi (export comptable).
- Gestion multi-entreprises.

---

© UBM SARL — UBM Facturation. Projet livré clé en main, prêt à être déployé et personnalisé.
