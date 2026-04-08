<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    /**
     * Solo admin puede listar todas las empresas.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Admin puede ver cualquier empresa, empresa solo la propia.
     */
    public function view(User $user, Company $company): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('empresa') &&
            $user->company &&
            $user->company->id === $company->id;
    }

    /**
     * Solo admin puede crear empresas.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Solo admin puede actualizar empresas.
     */
    public function update(User $user, Company $company): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Solo admin puede eliminar empresas.
     */
    public function delete(User $user, Company $company): bool
    {
        return $user->hasRole('admin');
    }
}
