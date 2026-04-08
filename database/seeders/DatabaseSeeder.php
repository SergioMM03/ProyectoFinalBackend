<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run()
    {
        // 1. Crear roles y permisos (debe ir primero)
        $this->call(RoleAndPermissionSeeder::class);

        // 2. Crear usuario administrador
        $admin = User::create([
            'name' => 'Administrador',
            'email' => 'admin@cuponera.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
        $admin->assignRole('admin');

        // 3. Crear usuario cliente de prueba
        $clientUser = User::create([
            'name' => 'Cliente Demo',
            'email' => 'cliente@cuponera.com',
            'password' => Hash::make('password123'),
            'role' => 'cliente',
        ]);
        $clientUser->assignRole('cliente');

        Client::create([
            'user_id' => $clientUser->id,
            'first_name' => 'Cliente',
            'last_name' => 'Demo',
            'phone' => '77001234',
            'address' => 'San Salvador',
            'dui' => '123456789',
        ]);

        // 4. Datos base
        $this->call([
            CategorySeeder::class,
            CompanySeeder::class,
            OfferSeeder::class,
        ]);
    }
}
