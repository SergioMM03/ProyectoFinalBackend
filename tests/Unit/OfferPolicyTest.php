<?php

use App\Models\User;
use App\Models\Company;
use App\Models\Category;
use App\Models\Offer;
use App\Policies\OfferPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    seedRolesAndPermissions();
});

// ─── VIEW ────────────────────────────────────────────────────────────────────

it('cualquier usuario puede ver oferta aprobada', function () {
    $offer = Offer::factory()->make(['status' => 'approved']);
    $policy = new OfferPolicy();

    expect($policy->view(null, $offer))->toBeTrue();
});

it('guest no puede ver oferta pendiente', function () {
    $offer = Offer::factory()->make(['status' => 'pending']);
    $policy = new OfferPolicy();

    expect($policy->view(null, $offer))->toBeFalse();
});

it('admin puede ver cualquier oferta', function () {
    $admin = User::factory()->admin()->create();
    $admin->assignRole('admin');

    $offer = Offer::factory()->make(['status' => 'pending']);
    $policy = new OfferPolicy();

    expect($policy->view($admin, $offer))->toBeTrue();
});

it('empresa puede ver oferta de su propia company', function () {
    $user = User::factory()->empresa()->create();
    $user->assignRole('empresa');

    $category = Category::factory()->create();
    $company  = Company::factory()->create([
        'user_id'     => $user->id,
        'category_id' => $category->id,
    ]);
    $user->load('company');

    $offer = Offer::factory()->make([
        'company_id' => $company->id,
        'status'     => 'pending',
    ]);

    $policy = new OfferPolicy();
    expect($policy->view($user, $offer))->toBeTrue();
});

it('empresa no puede ver oferta pendiente de otra company', function () {
    $user = User::factory()->empresa()->create();
    $user->assignRole('empresa');

    $category = Category::factory()->create();
    Company::factory()->create([
        'user_id'     => $user->id,
        'category_id' => $category->id,
    ]);
    $user->load('company');

    $otherCompany = Company::factory()->create(['category_id' => $category->id]);
    $offer = Offer::factory()->make([
        'company_id' => $otherCompany->id,
        'status'     => 'pending',
    ]);

    $policy = new OfferPolicy();
    expect($policy->view($user, $offer))->toBeFalse();
});

// ─── UPDATE ──────────────────────────────────────────────────────────────────

it('admin puede actualizar cualquier oferta', function () {
    $admin = User::factory()->admin()->create();
    $admin->assignRole('admin');

    $offer = Offer::factory()->make();
    $policy = new OfferPolicy();

    expect($policy->update($admin, $offer))->toBeTrue();
});

it('empresa puede actualizar su propia oferta', function () {
    $user = User::factory()->empresa()->create();
    $user->assignRole('empresa');

    $category = Category::factory()->create();
    $company  = Company::factory()->create([
        'user_id'     => $user->id,
        'category_id' => $category->id,
    ]);
    $user->load('company');

    $offer = Offer::factory()->make(['company_id' => $company->id]);
    $policy = new OfferPolicy();

    expect($policy->update($user, $offer))->toBeTrue();
});

it('empresa no puede actualizar oferta de otra company', function () {
    $user = User::factory()->empresa()->create();
    $user->assignRole('empresa');

    $category = Category::factory()->create();
    Company::factory()->create([
        'user_id'     => $user->id,
        'category_id' => $category->id,
    ]);
    $user->load('company');

    $otherCompany = Company::factory()->create(['category_id' => $category->id]);
    $offer = Offer::factory()->make(['company_id' => $otherCompany->id]);
    $policy = new OfferPolicy();

    expect($policy->update($user, $offer))->toBeFalse();
});

// ─── DELETE ──────────────────────────────────────────────────────────────────

it('solo admin puede eliminar ofertas', function () {
    $admin = User::factory()->admin()->create();
    $admin->assignRole('admin');

    $policy = new OfferPolicy();
    $offer  = Offer::factory()->make();

    expect($policy->delete($admin, $offer))->toBeTrue();
});

it('empresa no puede eliminar ofertas', function () {
    $user = User::factory()->empresa()->create();
    $user->assignRole('empresa');

    $policy = new OfferPolicy();
    $offer  = Offer::factory()->make();

    expect($policy->delete($user, $offer))->toBeFalse();
});

it('cliente no puede eliminar ofertas', function () {
    $user = User::factory()->cliente()->create();
    $user->assignRole('cliente');

    $policy = new OfferPolicy();
    $offer  = Offer::factory()->make();

    expect($policy->delete($user, $offer))->toBeFalse();
});
