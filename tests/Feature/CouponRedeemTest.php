<?php

use App\Models\Offer;
use App\Models\Coupon;
use App\Models\Purchase;

// ─── CANJE EXITOSO ───────────────────────────────────────────────────────────

it('empresa canjea cupon exitosamente', function () {
    $empresa = createEmpresaUser();

    $offer = Offer::factory()->create([
        'company_id' => $empresa->company->id,
        'status'     => 'approved',
    ]);

    $purchase = Purchase::factory()->create();
    $coupon   = Coupon::factory()->create([
        'offer_id'        => $offer->id,
        'purchase_id'     => $purchase->id,
        'status'          => 'available',
        'expiration_date'  => now()->addMonth(),
    ]);

    $response = $this->actingAs($empresa, 'sanctum')
        ->postJson('/api/empresa/coupons/redeem', ['code' => $coupon->code]);

    $response->assertStatus(200)
             ->assertJsonPath('message', 'Cupón canjeado exitosamente');

    $this->assertDatabaseHas('coupons', [
        'id'     => $coupon->id,
        'status' => 'redeemed',
    ]);
});

// ─── VALIDACIONES DE CANJE ───────────────────────────────────────────────────

it('rechaza canje de cupon ya canjeado', function () {
    $empresa = createEmpresaUser();

    $offer = Offer::factory()->create([
        'company_id' => $empresa->company->id,
    ]);

    $coupon = Coupon::factory()->redeemed()->create([
        'offer_id' => $offer->id,
    ]);

    $this->actingAs($empresa, 'sanctum')
         ->postJson('/api/empresa/coupons/redeem', ['code' => $coupon->code])
         ->assertStatus(400)
         ->assertJsonPath('message', 'Este cupón ya fue canjeado o no está disponible');
});

it('rechaza canje de cupon expirado', function () {
    $empresa = createEmpresaUser();

    $offer = Offer::factory()->create([
        'company_id' => $empresa->company->id,
    ]);

    $coupon = Coupon::factory()->expired()->create([
        'offer_id' => $offer->id,
        'status'   => 'available',
    ]);

    $this->actingAs($empresa, 'sanctum')
         ->postJson('/api/empresa/coupons/redeem', ['code' => $coupon->code])
         ->assertStatus(400)
         ->assertJsonPath('message', 'Este cupón ha expirado');
});

it('empresa no puede canjear cupones de otra empresa', function () {
    $empresa1 = createEmpresaUser();
    $empresa2 = createEmpresaUser();

    $offer = Offer::factory()->create([
        'company_id' => $empresa2->company->id,
    ]);

    $coupon = Coupon::factory()->create([
        'offer_id' => $offer->id,
        'status'   => 'available',
        'expiration_date' => now()->addMonth(),
    ]);

    $this->actingAs($empresa1, 'sanctum')
         ->postJson('/api/empresa/coupons/redeem', ['code' => $coupon->code])
         ->assertStatus(403);
});

it('rechaza canje con codigo inexistente', function () {
    $empresa = createEmpresaUser();

    $this->actingAs($empresa, 'sanctum')
         ->postJson('/api/empresa/coupons/redeem', ['code' => 'NOEXISTE999'])
         ->assertStatus(422)
         ->assertJsonValidationErrors(['code']);
});

// ─── ADMIN CANJE ─────────────────────────────────────────────────────────────

it('admin puede canjear cualquier cupon', function () {
    $admin = createAdminUser();

    $coupon = Coupon::factory()->create([
        'status'          => 'available',
        'expiration_date'  => now()->addMonth(),
    ]);

    $this->actingAs($admin, 'sanctum')
         ->postJson('/api/admin/coupons/redeem', ['code' => $coupon->code])
         ->assertStatus(200);

    $this->assertDatabaseHas('coupons', [
        'id'     => $coupon->id,
        'status' => 'redeemed',
    ]);
});

it('cliente no puede canjear cupones', function () {
    $cliente = createClientUser();

    $coupon = Coupon::factory()->create(['status' => 'available']);

    $this->actingAs($cliente, 'sanctum')
         ->postJson('/api/empresa/coupons/redeem', ['code' => $coupon->code])
         ->assertStatus(403);
});
