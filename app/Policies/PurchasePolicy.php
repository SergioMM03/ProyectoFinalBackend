<?php

namespace App\Policies;

use App\Models\Purchase;
use App\Models\User;

class PurchasePolicy
{
    /**
     * Solo admin y clientes pueden ver compras.
     * Clientes solo las suyas.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('cliente');
    }

    /**
     * Cliente solo puede ver sus propias compras.
     */
    public function view(User $user, Purchase $purchase): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('cliente') &&
            $user->client &&
            $purchase->client_id === $user->client->id;
    }

    /**
     * Solo clientes pueden crear compras.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('cliente');
    }
}
