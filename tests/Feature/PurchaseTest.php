<?php

use App\Models\Offer;
use App\Models\Coupon;
use App\Models\Company;
use App\Models\Category;

// ─── COMPRA EXITOSA ──────────────────────────────────────────────────────────

it('cliente compra cupones exitosamente', function () {
    $user = createClientUser();

    $category = Category::factory()->create();
    $company  = Company::factory()->create(['category_id' => $category->id]);

    $offer = Offer::factory()->create([
        'company_id'    => $company->id,
        'status'        => 'approved',
        'offer_price'   => 15.00,
        'start_date'    => now()->subDay(),
        'end_date'      => now()->addDay(),
        'limit_date'    => now()->addMonth(),
        'coupon_limit'  => 10,
    ]);

    $response = $this->actingAs($user, 'sanctum')
        ->postJson('/api/purchases', [
            'offer_id' => $offer->id,
            'quantity'  => 3,
        ]);

    $response->assertStatus(201)
             ->assertJsonStructure(['message', 'purchase']);

    // Verificar que se crearon 3 cupones
    $this->assertDatabaseCount('coupons', 3);
    $this->assertDatabaseHas('coupons', [
        'offer_id' => $offer->id,
        'status'   => 'available',
    ]);

    // Verificar el total_amount = 15.00 * 3 = 45.00
    $this->assertDatabaseHas('purchases', [
        'client_id'    => $user->client->id,
        'total_amount' => 45.00,
    ]);
});

// ─── VALIDACIONES DE COMPRA ──────────────────────────────────────────────────

it('rechaza compra si oferta no esta aprobada', function () {
    $user  = createClientUser();
    $offer = Offer::factory()->pending()->create();

    $this->actingAs($user, 'sanctum')
         ->postJson('/api/purchases', [
             'offer_id' => $offer->id,
             'quantity'  => 1,
         ])->assertStatus(400)
           ->assertJsonPath('message', 'Oferta no disponible');
});

it('rechaza compra si oferta esta fuera de vigencia', function () {
    $user  = createClientUser();
    $offer = Offer::factory()->expired()->create();

    $this->actingAs($user, 'sanctum')
         ->postJson('/api/purchases', [
             'offer_id' => $offer->id,
             'quantity'  => 1,
         ])->assertStatus(400)
           ->assertJsonPath('message', 'Oferta fuera de vigencia');
});

it('rechaza compra si se excede el limite de cupones', function () {
    $user     = createClientUser();
    $category = Category::factory()->create();
    $company  = Company::factory()->create(['category_id' => $category->id]);

    $offer = Offer::factory()->create([
        'company_id'   => $company->id,
        'status'       => 'approved',
        'coupon_limit' => 2,
        'start_date'   => now()->subDay(),
        'end_date'     => now()->addDay(),
        'limit_date'   => now()->addMonth(),
    ]);

    // Crear 2 cupones existentes (se agota el limite)
    $purchase = \App\Models\Purchase::factory()->create(['client_id' => $user->client->id]);
    Coupon::factory()->count(2)->create([
        'offer_id'    => $offer->id,
        'purchase_id' => $purchase->id,
    ]);

    $this->actingAs($user, 'sanctum')
         ->postJson('/api/purchases', [
             'offer_id' => $offer->id,
             'quantity'  => 1,
         ])->assertStatus(400)
           ->assertJsonPath('message', 'No hay suficientes cupones disponibles');
});

// ─── AUTORIZACION ────────────────────────────────────────────────────────────

it('empresa no puede comprar cupones', function () {
    $empresa = createEmpresaUser();

    $offer = Offer::factory()->create(['status' => 'approved']);

    $this->actingAs($empresa, 'sanctum')
         ->postJson('/api/purchases', [
             'offer_id' => $offer->id,
             'quantity'  => 1,
         ])->assertStatus(403);
});

it('usuario no autenticado no puede comprar', function () {
    $offer = Offer::factory()->create(['status' => 'approved']);

    $this->postJson('/api/purchases', [
        'offer_id' => $offer->id,
        'quantity'  => 1,
    ])->assertStatus(401);
});

// ─── MIS CUPONES ─────────────────────────────────────────────────────────────

it('cliente ve solo sus propios cupones', function () {
    $user1 = createClientUser();
    $user2 = createClientUser();

    $purchase1 = \App\Models\Purchase::factory()->create(['client_id' => $user1->client->id]);
    $purchase2 = \App\Models\Purchase::factory()->create(['client_id' => $user2->client->id]);

    Coupon::factory()->count(3)->create(['purchase_id' => $purchase1->id]);
    Coupon::factory()->count(2)->create(['purchase_id' => $purchase2->id]);

    $response = $this->actingAs($user1, 'sanctum')
                     ->getJson('/api/my-coupons');

    $response->assertStatus(200);
    expect($response->json('data'))->toHaveCount(3);
});
