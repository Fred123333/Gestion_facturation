{{--
    Logo UBM SARL.
    $variant = 'full' (logo + texte) ou 'mark' (monogramme seul).
    Remplacez les fichiers dans public/logo/ par le logo officiel pour
    mettre à jour l'ensemble de l'application d'un seul coup.
--}}
@php($variant = $variant ?? 'full')
<img src="{{ asset($variant === 'mark' ? 'logo/ubm-mark.svg' : 'logo/ubm-logo.svg') }}"
     alt="UBM SARL — Facturation"
     height="{{ $variant === 'mark' ? 36 : 40 }}"
     class="ubm-logo {{ $class ?? '' }}">
