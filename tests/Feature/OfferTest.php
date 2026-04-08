<?php

use App\Models\Offer;
use App\Models\Company;
use App\Models\Category;

// ─── LISTADO PUBLICO ─────────────────────────────────────────────────────────

it('lista solo ofertas aprobadas y vigentes en endpoint publico', function () {
    seedRolesAndPermissions();

    $category = Category::factory()->create();
    $company  = Company::factory()->create(['category_id' => $category->id]);

    // Oferta visible (aprobada + vigente)
    Offer::factory()->create([
        'company_id' => $company->id,
        'status'     => 'approved',
        'start_date' => now()->subDay(),
        'end_date'   => now()->addDay(),
    ]);

    // Oferta pendiente (no debe aparecer)
    Offer::factory()->pending()->create(['company_id' => $company->id]);

    // Oferta expirada (no debe aparecer)
    Offer::factory()->expired()->create(['company_id' => $company->id]);

    $response = $this->getJson('/api/offers');

    $response->assertStatus(200);
    expect($response->json('data'))->toHaveCount(1);
});

it('devuelve las ofertas con company y category cargados', function () {
    seedRolesAndPermissions();

    $category = Category::factory()->create();
    $company  = Company::factory()->create(['category_id' => $category->id]);

    Offer::factory()->create([
        'company_id' => $company->id,
        'status'     => 'approved',
        'start_date' => now()->subDay(),
        'end_date'   => now()->addDay(),
    ]);

    $response = $this->getJson('/api/offers');

    $response->assertStatus(200)
             ->assertJsonStructure([
                 'data' => [
                     '*' => ['id', 'title', 'regular_price', 'offer_price', 'status', 'company']
                 ]
             ]);
});

// ─── OFERTAS POR EMPRESA ─────────────────────────────────────────────────────

it('empresa solo ve sus propias ofertas', function () {
    $empresa1 = createEmpresaUser();
    $empresa2 = createEmpresaUser();

    Offer::factory()->count(3)->create(['company_id' => $empresa1->company->id]);
    Offer::factory()->count(2)->create(['company_id' => $empresa2->company->id]);

    $response = $this->actingAs($empresa1, 'sanctum')
                     ->getJson('/api/empresa/offers');

    $response->assertStatus(200);
    expect($response->json('data'))->toHaveCount(3);
});

it('empresa puede crear oferta para su propia company', function () {
    $empresa = createEmpresaUser();

    $response = $this->actingAs($empresa, 'sanctum')
        ->postJson('/api/empresa/offers', [
            'company_id'    => $empresa->company->id,
            'title'         => 'Promo 2x1',
            'regular_price' => 20.00,
            'offer_price'   => 10.00,
            'start_date'    => now()->addDay()->toDateString(),
            'end_date'      => now()->addWeek()->toDateString(),
            'limit_date'    => now()->addMonth()->toDateString(),
            'coupon_limit'  => 50,
            'description'   => 'Promocion especial',
            'details'       => 'Aplican restricciones',
        ]);

    $response->assertStatus(201)
             ->assertJsonPath('offer.status', 'pending');

    $this->assertDatabaseHas('offers', [
        'title'  => 'Promo 2x1',
        'status' => 'pending',
    ]);
});

it('empresa no puede crear oferta para otra company', function () {
    $empresa1 = createEmpresaUser();
    $empresa2 = createEmpresaUser();

    $this->actingAs($empresa1, 'sanctum')
         ->postJson('/api/empresa/offers', [
             'company_id'    => $empresa2->company->id,
             'title'         => 'Intrusa',
             'regular_price' => 20.00,
             'offer_price'   => 10.00,
             'start_date'    => now()->addDay()->toDateString(),
             'end_date'      => now()->addWeek()->toDateString(),
             'limit_date'    => now()->addMonth()->toDateString(),
             'description'   => 'No deberia crearse',
         ])->assertStatus(403);
});

// ─── ADMIN: APROBAR / RECHAZAR ───────────────────────────────────────────────

it('admin puede aprobar una oferta pendiente', function () {
    $admin = createAdminUser();
    $offer = Offer::factory()->pending()->create();

    $this->actingAs($admin, 'sanctum')
         ->patchJson("/api/admin/offers/{$offer->id}/approve")
         ->assertStatus(200)
         ->assertJsonPath('offer.status', 'approved');

    $this->assertDatabaseHas('offers', ['id' => $offer->id, 'status' => 'approved']);
});

it('admin puede rechazar una oferta', function () {
    $admin = createAdminUser();
    $offer = Offer::factory()->pending()->create();

    $this->actingAs($admin, 'sanctum')
         ->patchJson("/api/admin/offers/{$offer->id}/reject")
         ->assertStatus(200)
         ->assertJsonPath('offer.status', 'rejected');
});

it('cliente no puede aprobar ofertas', function () {
    $cliente = createClientUser();
    $offer   = Offer::factory()->pending()->create();

    $this->actingAs($cliente, 'sanctum')
         ->patchJson("/api/admin/offers/{$offer->id}/approve")
         ->assertStatus(403);
});

it('empresa no puede aprobar ofertas', function () {
    $empresa = createEmpresaUser();
    $offer   = Offer::factory()->pending()->create();

    $this->actingAs($empresa, 'sanctum')
         ->patchJson("/api/admin/offers/{$offer->id}/approve")
         ->assertStatus(403);
});
