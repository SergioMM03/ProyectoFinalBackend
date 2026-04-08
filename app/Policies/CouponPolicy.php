<?php

namespace App\Policies;

use App\Models\Coupon;
use App\Models\User;

class CouponPolicy
{
    /**
     * Un cliente solo puede ver sus propios cupones.
     * Admin puede ver todos.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('cliente');
    }

    /**
     * Un cliente solo puede ver su propio cupón.
     * La empresa puede ver cupones de sus ofertas.
     * Admin puede ver cualquiera.
     */
    public function view(User $user, Coupon $coupon): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('cliente') && $user->client) {
            return $coupon->purchase && $coupon->purchase->client_id === $user->client->id;
        }

        if ($user->hasRole('empresa') && $user->company) {
            return $coupon->offer && $coupon->offer->company_id === $user->company->id;
        }

        return false;
    }

    /**
     * Solo empresa puede canjear (redimir) un cupón de sus ofertas.
     */
    public function redeem(User $user, Coupon $coupon): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('empresa') &&
            $user->company &&
            $coupon->offer &&
            $coupon->offer->company_id === $user->company->id;
    }
}
