<?php

use App\Models\User;
use App\Models\Client;

// ─── REGISTRO ────────────────────────────────────────────────────────────────

it('registra un nuevo cliente exitosamente', function () {
    seedRolesAndPermissions();

    $response = $this->postJson('/api/register', [
        'first_name' => 'Juan',
        'last_name'  => 'Perez',
        'email'      => 'juan@example.com',
        'password'   => 'secret123',
        'phone'      => '77778888',
        'address'    => 'Col. Escalon, San Salvador',
        'dui'        => '012345678',
    ]);

    $response->assertStatus(200)
             ->assertJsonStructure(['user', 'token', 'role'])
             ->assertJsonPath('role', 'cliente');

    $this->assertDatabaseHas('users', ['email' => 'juan@example.com']);
    $this->assertDatabaseHas('clients', ['dui' => '012345678']);
});

it('rechaza registro con email duplicado', function () {
    seedRolesAndPermissions();

    User::factory()->create(['email' => 'duplicado@example.com']);

    $this->postJson('/api/register', [
        'first_name' => 'Test',
        'last_name'  => 'User',
        'email'      => 'duplicado@example.com',
        'password'   => 'secret123',
        'phone'      => '77771111',
        'address'    => 'Calle 1',
        'dui'        => '099999999',
    ])->assertStatus(422)
      ->assertJsonValidationErrors(['email']);
});

it('rechaza registro con DUI duplicado', function () {
    seedRolesAndPermissions();

    $user = createClientUser([], ['dui' => '111111111']);

    $this->postJson('/api/register', [
        'first_name' => 'Otro',
        'last_name'  => 'Cliente',
        'email'      => 'otro@example.com',
        'password'   => 'secret123',
        'phone'      => '77772222',
        'address'    => 'Calle 2',
        'dui'        => '111111111',
    ])->assertStatus(422)
      ->assertJsonValidationErrors(['dui']);
});

it('rechaza registro sin campos requeridos', function () {
    seedRolesAndPermissions();

    $this->postJson('/api/register', [])
         ->assertStatus(422)
         ->assertJsonValidationErrors([
             'first_name', 'last_name', 'email', 'password', 'phone', 'address', 'dui'
         ]);
});

// ─── LOGIN ───────────────────────────────────────────────────────────────────

it('inicia sesion con credenciales correctas', function () {
    seedRolesAndPermissions();

    $user = User::factory()->create(['password' => bcrypt('mipassword')]);
    $user->assignRole('cliente');

    $response = $this->postJson('/api/login', [
        'email'    => $user->email,
        'password' => 'mipassword',
    ]);

    $response->assertStatus(200)
             ->assertJsonStructure(['user', 'token', 'roles', 'role']);
});

it('rechaza login con contrasena incorrecta', function () {
    seedRolesAndPermissions();

    $user = User::factory()->create(['password' => bcrypt('correcta')]);

    $this->postJson('/api/login', [
        'email'    => $user->email,
        'password' => 'incorrecta',
    ])->assertStatus(401)
      ->assertJsonPath('message', 'Credenciales incorrectas');
});

it('rechaza login con email inexistente', function () {
    seedRolesAndPermissions();

    $this->postJson('/api/login', [
        'email'    => 'noexiste@example.com',
        'password' => 'cualquiera',
    ])->assertStatus(401);
});

// ─── ME / LOGOUT / CHANGE PASSWORD ──────────────────────────────────────────

it('obtiene informacion del usuario autenticado', function () {
    $user = createClientUser();

    $this->actingAs($user, 'sanctum')
         ->getJson('/api/me')
         ->assertStatus(200)
         ->assertJsonStructure(['user', 'roles', 'permissions']);
});

it('cierra sesion correctamente', function () {
    $user = createClientUser();

    $token = $user->createToken('test-token')->plainTextToken;

    $this->withHeaders(['Authorization' => "Bearer {$token}"])
         ->postJson('/api/logout')
         ->assertStatus(200)
         ->assertJsonPath('message', 'Sesión cerrada correctamente');
});

it('cambia la contrasena correctamente', function () {
    $user = createClientUser(['password' => bcrypt('actual123')]);

    $this->actingAs($user, 'sanctum')
         ->postJson('/api/change-password', [
             'current_password'          => 'actual123',
             'new_password'              => 'nueva456',
             'new_password_confirmation' => 'nueva456',
         ])->assertStatus(200)
           ->assertJsonPath('message', 'Contraseña actualizada correctamente');
});

it('rechaza cambio de contrasena con current_password incorrecto', function () {
    $user = createClientUser(['password' => bcrypt('verdadera')]);

    $this->actingAs($user, 'sanctum')
         ->postJson('/api/change-password', [
             'current_password'          => 'falsa',
             'new_password'              => 'nueva456',
             'new_password_confirmation' => 'nueva456',
         ])->assertStatus(400);
});

it('requiere autenticacion para acceder a /me', function () {
    $this->getJson('/api/me')
         ->assertStatus(401);
});
