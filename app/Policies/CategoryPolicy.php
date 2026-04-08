<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    /**
     * Cualquier usuario autenticado puede ver categorías.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Solo admin puede crear categorías.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Solo admin puede actualizar categorías.
     */
    public function update(User $user, Category $category): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Solo admin puede eliminar categorías.
     */
    public function delete(User $user, Category $category): bool
    {
        return $user->hasRole('admin');
    }
}
