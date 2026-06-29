<?php

if (! function_exists('money')) {
    /**
     * Formate un montant avec la devise de l'application (FCFA par défaut).
     * Exemple : money(1500000) => « 1 500 000 FCFA »
     */
    function money(float|int|null $amount, ?string $symbol = null): string
    {
        $symbol = $symbol ?? config('app.currency_symbol', 'FCFA');
        $formatted = number_format((float) $amount, 0, ',', ' ');

        return "{$formatted} {$symbol}";
    }
}
