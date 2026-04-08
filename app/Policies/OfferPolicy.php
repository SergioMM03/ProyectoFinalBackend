<?php

namespace App\Policies;

use App\Models\Offer;
use App\Models\User;

class OfferPolicy
{
    /**
     * Cualquier usuario autenticado puede ver ofertas aprobadas.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Cualquier usuario autenticado puede ver una oferta aprobada.
     */
    public function view(?User $user, Offer $offer): bool
    {
        // Ofertas aprobadas son públicas
        if ($offer->status === 'approved') {
            return true;
        }

        // Ofertas no aprobadas solo visibles para admin o la empresa dueña
        if (!$user) {
            return false;
        }

        return $user->hasRole('admin') ||
            ($user->hasRole('empresa') && $user->company && $user->company->id === $offer->company_id);
    }

    /**
     * Solo admin y empresa pueden crear ofertas.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('empresa');
    }

    /**
     * Solo admin o la empresa dueña pueden actualizar una oferta.
     */
    public function update(User $user, Offer $offer): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('empresa') &&
            $user->company &&
            $user->company->id === $offer->company_id;
    }

    /**
     * Solo admin puede eliminar ofertas.
     */
    public function delete(User $user, Offer $offer): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Solo admin puede aprobar/rechazar ofertas.
     */
    public function approve(User $user, Offer $offer): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Solo admin puede rechazar ofertas.
     */
    public function reject(User $user, Offer $offer): bool
    {
        return $user->hasRole('admin');
    }
}
