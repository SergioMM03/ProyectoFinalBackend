<?php

use App\Models\Category;
use App\Models\Company;
use App\Models\Client;
use App\Models\Offer;

// ─── CATEGORIAS ──────────────────────────────────────────────────────────────

it('admin puede listar categorias', function () {
    $admin = createAdminUser();

    Category::factory()->count(3)->create();

    $this->actingAs($admin, 'sanctum')
         ->getJson('/api/admin/categories')
         ->assertStatus(200);
});

it('admin puede crear una categoria', function () {
    $admin = createAdminUser();

    $this->actingAs($admin, 'sanctum')
         ->postJson('/api/admin/categories', ['name' => 'Nueva Categoria'])
         ->assertStatus(201)
         ->assertJsonPath('category.name', 'Nueva Categoria');

    $this->assertDatabaseHas('categories', ['name' => 'Nueva Categoria']);
});

it('admin puede actualizar una categoria', function () {
    $admin    = createAdminUser();
    $category = Category::factory()->create(['name' => 'Original']);

    $this->actingAs($admin, 'sanctum')
         ->putJson("/api/admin/categories/{$category->id}", ['name' => 'Modificada'])
         ->assertStatus(200);

    $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Modificada']);
});

it('admin puede eliminar una categoria', function () {
    $admin    = createAdminUser();
    $category = Category::factory()->create();

    $this->actingAs($admin, 'sanctum')
         ->deleteJson("/api/admin/categories/{$category->id}")
         ->assertStatus(200);

    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

it('cliente no puede crear categorias', function () {
    $cliente = createClientUser();

    $this->actingAs($cliente, 'sanctum')
         ->postJson('/api/admin/categories', ['name' => 'Prohibida'])
         ->assertStatus(403);
});

// ─── EMPRESAS ────────────────────────────────────────────────────────────────

it('admin puede listar empresas', function () {
    $admin = createAdminUser();

    Company::factory()->count(2)->create();

    $this->actingAs($admin, 'sanctum')
         ->getJson('/api/admin/companies')
         ->assertStatus(200);
});

it('admin puede crear una empresa', function () {
    $admin    = createAdminUser();
    $category = Category::factory()->create();

    $this->actingAs($admin, 'sanctum')
         ->postJson('/api/admin/companies', [
             'name'                  => 'Mi Restaurante',
             'code'                  => 'REST001',
             'address'               => 'Col. Centro',
             'contact_name'          => 'Jose Lopez',
             'phone'                 => '77779999',
             'email'                 => 'rest@test.com',
             'commission_percentage' => 10,
             'category_id'           => $category->id,
         ])->assertStatus(201);

    $this->assertDatabaseHas('companies', ['code' => 'REST001']);
});

it('admin puede eliminar una empresa', function () {
    $admin   = createAdminUser();
    $company = Company::factory()->create();

    $this->actingAs($admin, 'sanctum')
         ->deleteJson("/api/admin/companies/{$company->id}")
         ->assertStatus(200);

    $this->assertDatabaseMissing('companies', ['id' => $company->id]);
});

it('empresa no puede acceder al CRUD de empresas', function () {
    $empresa = createEmpresaUser();

    $this->actingAs($empresa, 'sanctum')
         ->getJson('/api/admin/companies')
         ->assertStatus(403);
});

// ─── CLIENTES (SOLO LECTURA) ─────────────────────────────────────────────────

it('admin puede listar clientes', function () {
    $admin = createAdminUser();

    createClientUser();
    createClientUser();

    $this->actingAs($admin, 'sanctum')
         ->getJson('/api/admin/clients')
         ->assertStatus(200)
         ->assertJsonStructure(['clients']);
});

it('admin puede ver detalle de un cliente', function () {
    $admin  = createAdminUser();
    $user   = createClientUser();
    $client = $user->client;

    $this->actingAs($admin, 'sanctum')
         ->getJson("/api/admin/clients/{$client->id}")
         ->assertStatus(200)
         ->assertJsonStructure(['client' => ['id', 'first_name', 'last_name', 'email']]);
});

it('cliente no puede acceder al listado de clientes', function () {
    $cliente = createClientUser();

    $this->actingAs($cliente, 'sanctum')
         ->getJson('/api/admin/clients')
         ->assertStatus(403);
});

// ─── OFERTAS ADMIN ───────────────────────────────────────────────────────────

it('admin ve todas las ofertas del sistema', function () {
    $admin = createAdminUser();

    Offer::factory()->count(5)->create();

    $response = $this->actingAs($admin, 'sanctum')
                     ->getJson('/api/admin/offers');

    $response->assertStatus(200);
    expect($response->json('data'))->toHaveCount(5);
});

it('admin puede eliminar una oferta', function () {
    $admin = createAdminUser();
    $offer = Offer::factory()->create();

    $this->actingAs($admin, 'sanctum')
         ->deleteJson("/api/admin/offers/{$offer->id}")
         ->assertStatus(200);

    $this->assertDatabaseMissing('offers', ['id' => $offer->id]);
});

it('empresa no puede eliminar ofertas', function () {
    $empresa = createEmpresaUser();
    $offer   = Offer::factory()->create(['company_id' => $empresa->company->id]);

    $this->actingAs($empresa, 'sanctum')
         ->deleteJson("/api/admin/offers/{$offer->id}")
         ->assertStatus(403);
});
