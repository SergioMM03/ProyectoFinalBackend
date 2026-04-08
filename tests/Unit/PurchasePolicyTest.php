<?php

use App\Models\User;
use App\Models\Client;
use App\Models\Purchase;
use App\Policies\PurchasePolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    seedRolesAndPermissions();
});

it('solo clientes pueden crear compras', function () {
    $cliente = User::factory()->cliente()->create();
    $cliente->assignRole('cliente');

    $policy = new PurchasePolicy();
    expect($policy->create($cliente))->toBeTrue();
});

it('empresa no puede crear compras', function () {
    $empresa = User::factory()->empresa()->create();
    $empresa->assignRole('empresa');

    $policy = new PurchasePolicy();
    expect($policy->create($empresa))->toBeFalse();
});

it('admin no puede crear compras directamente', function () {
    $admin = User::factory()->admin()->create();
    $admin->assignRole('admin');

    $policy = new PurchasePolicy();
    // Admin no tiene role 'cliente', asi que la policy retorna false
    expect($policy->create($admin))->toBeFalse();
});

it('cliente puede ver su propia compra', function () {
    $user   = User::factory()->cliente()->create();
    $user->assignRole('cliente');
    $client = Client::factory()->create(['user_id' => $user->id]);
    $user->load('client');

    $purchase = Purchase::factory()->create(['client_id' => $client->id]);

    $policy = new PurchasePolicy();
    expect($policy->view($user, $purchase))->toBeTrue();
});

it('cliente no puede ver compra de otro cliente', function () {
    $user1 = User::factory()->cliente()->create();
    $user1->assignRole('cliente');
    $client1 = Client::factory()->create(['user_id' => $user1->id]);
    $user1->load('client');

    $client2  = Client::factory()->create();
    $purchase = Purchase::factory()->create(['client_id' => $client2->id]);

    $policy = new PurchasePolicy();
    expect($policy->view($user1, $purchase))->toBeFalse();
});

it('admin puede ver cualquier compra', function () {
    $admin = User::factory()->admin()->create();
    $admin->assignRole('admin');

    $purchase = Purchase::factory()->create();

    $policy = new PurchasePolicy();
    expect($policy->view($admin, $purchase))->toBeTrue();
});
