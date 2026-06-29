<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

/**
 * Règles d'accès aux factures.
 *  - Administrateur : lecture seule sur tout.
 *  - Comptable      : gestion complète.
 *  - Client         : lecture des seules factures qui lui appartiennent.
 */
class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isAccountant() || $user->isClient();
    }

    public function view(User $user, Invoice $invoice): bool
    {
        if ($user->isAdmin() || $user->isAccountant()) {
            return true;
        }

        // Le client ne voit que ses propres factures.
        return $user->isClient()
            && optional($user->clientProfile)->id === $invoice->client_id;
    }

    public function create(User $user): bool
    {
        return $user->isAccountant();
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $user->isAccountant() && $invoice->isEditable();
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $user->isAccountant();
    }

    /** Encaisser un paiement / changer le statut. */
    public function manage(User $user, Invoice $invoice): bool
    {
        return $user->isAccountant();
    }
}
