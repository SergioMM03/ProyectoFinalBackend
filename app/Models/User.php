<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    /**
     * Relación con el perfil de cliente.
     */
    public function client()
    {
        return $this->hasOne(Client::class);
    }

    /**
     * Relación con la empresa (si el usuario es tipo empresa).
     */
    public function company()
    {
        return $this->hasOne(Company::class);
    }

    /**
     * Verificar si el usuario es administrador.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Verificar si el usuario es empresa.
     */
    public function isEmpresa(): bool
    {
        return $this->hasRole('empresa');
    }

    /**
     * Verificar si el usuario es cliente.
     */
    public function isCliente(): bool
    {
        return $this->hasRole('cliente');
    }

    /**
     * Guard name para Spatie (Sanctum).
     */
    protected $guard_name = 'sanctum';
}
