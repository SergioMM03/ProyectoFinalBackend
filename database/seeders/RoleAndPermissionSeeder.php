<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos para cada recurso

        // Permisos de categorías
        Permission::create(['name' => 'categories.index', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'categories.store', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'categories.update', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'categories.destroy', 'guard_name' => 'sanctum']);

        // Permisos de empresas
        Permission::create(['name' => 'companies.index', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'companies.show', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'companies.store', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'companies.update', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'companies.destroy', 'guard_name' => 'sanctum']);

        // Permisos de ofertas
        Permission::create(['name' => 'offers.index', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'offers.show', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'offers.store', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'offers.update', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'offers.destroy', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'offers.approve', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'offers.reject', 'guard_name' => 'sanctum']);

        // Permisos de compras
        Permission::create(['name' => 'purchases.store', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'purchases.index', 'guard_name' => 'sanctum']);

        // Permisos de cupones
        Permission::create(['name' => 'coupons.index', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'coupons.redeem', 'guard_name' => 'sanctum']);

        // Permisos de clientes
        Permission::create(['name' => 'clients.index', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'clients.show', 'guard_name' => 'sanctum']);

        // Permisos de reportes
        Permission::create(['name' => 'reports.sales', 'guard_name' => 'sanctum']);
        Permission::create(['name' => 'reports.coupons', 'guard_name' => 'sanctum']);

        // Crear roles y asignar permisos

        // Administrador: acceso total
        $admin = Role::create(['name' => 'admin', 'guard_name' => 'sanctum']);
        $admin->givePermissionTo(Permission::all());

        // Empresa: gestiona sus ofertas
        $empresa = Role::create(['name' => 'empresa', 'guard_name' => 'sanctum']);
        $empresa->givePermissionTo([
            'offers.index',
            'offers.show',
            'offers.store',
            'offers.update',
            'coupons.redeem',
            'reports.coupons',
        ]);

        // Cliente: compra cupones y los visualiza
        $cliente = Role::create(['name' => 'cliente', 'guard_name' => 'sanctum']);
        $cliente->givePermissionTo([
            'offers.index',
            'offers.show',
            'purchases.store',
            'coupons.index',
        ]);
    }
}
