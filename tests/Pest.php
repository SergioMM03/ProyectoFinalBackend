<?php

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
*/

pest()->extend(Tests\TestCase::class)
    ->use(Illuminate\Foundation\Testing\RefreshDatabase::class)
    ->in('Feature');

pest()->extend(Tests\TestCase::class)
    ->in('Unit');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
| Funciones globales para crear usuarios con roles de prueba.
*/

use App\Models\User;
use App\Models\Client;
use App\Models\Company;
use App\Models\Category;
use Database\Seeders\RoleAndPermissionSeeder;

/**
 * Ejecutar el seeder de roles y permisos (necesario para Spatie).
 */
function seedRolesAndPermissions(): void
{
    // Evitar ejecutar multiples veces en el mismo test
    if (\Spatie\Permission\Models\Role::count() === 0) {
        (new RoleAndPermissionSeeder())->run();
    }
}

/**
 * Crear un usuario admin con rol asignado.
 */
function createAdminUser(array $overrides = []): User
{
    seedRolesAndPermissions();

    $user = User::factory()->admin()->create($overrides);
    $user->assignRole('admin');

    return $user;
}

/**
 * Crear un usuario cliente con perfil de Client asociado.
 */
function createClientUser(array $userOverrides = [], array $clientOverrides = []): User
{
    seedRolesAndPermissions();

    $user = User::factory()->cliente()->create($userOverrides);
    $user->assignRole('cliente');

    Client::factory()->create(array_merge([
        'user_id' => $user->id,
    ], $clientOverrides));

    // Recargar relacion
    $user->load('client');

    return $user;
}

/**
 * Crear un usuario empresa con Company asociada.
 */
function createEmpresaUser(array $userOverrides = [], array $companyOverrides = []): User
{
    seedRolesAndPermissions();

    $user = User::factory()->empresa()->create($userOverrides);
    $user->assignRole('empresa');

    $category = Category::factory()->create();

    Company::factory()->create(array_merge([
        'user_id' => $user->id,
        'category_id' => $category->id,
    ], $companyOverrides));

    // Recargar relaciones
    $user->load('company');

    return $user;
}
