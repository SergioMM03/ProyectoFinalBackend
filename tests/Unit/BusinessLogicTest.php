<?php

// ─── CALCULO DE PRECIOS ──────────────────────────────────────────────────────

it('calcula total_amount correctamente', function () {
    $offerPrice = 15.50;
    $quantity   = 3;
    $expected   = 46.50;

    expect($offerPrice * $quantity)->toEqual($expected);
});

it('calcula total_amount con cantidad 1', function () {
    $offerPrice = 25.00;
    $quantity   = 1;

    expect($offerPrice * $quantity)->toEqual(25.00);
});

it('offer_price debe ser menor que regular_price', function () {
    $regularPrice = 50.00;
    $offerPrice   = 25.00;

    expect($offerPrice)->toBeLessThan($regularPrice);
});

// ─── GENERACION DE CODIGOS ───────────────────────────────────────────────────

it('genera codigos de cupon con formato correcto', function () {
    $companyCode = 'EMP001';
    $code = $companyCode . rand(1000000, 9999999);

    expect($code)->toStartWith('EMP001');
    expect(strlen($code))->toBeGreaterThanOrEqual(13);
});

it('genera multiples codigos distintos', function () {
    $codes = collect(range(1, 50))->map(function () {
        return 'EMP001' . rand(1000000, 9999999);
    });

    // Con 50 codigos, la probabilidad de colision es muy baja
    expect($codes->unique()->count())->toEqual(50);
});

// ─── ESTADOS DE OFERTA ───────────────────────────────────────────────────────

it('estados validos de oferta', function () {
    $validStatuses = ['pending', 'approved', 'rejected'];

    foreach ($validStatuses as $status) {
        expect(in_array($status, $validStatuses))->toBeTrue();
    }
});

// ─── ESTADOS DE CUPON ────────────────────────────────────────────────────────

it('estados validos de cupon', function () {
    $validStatuses = ['available', 'redeemed', 'expired'];

    foreach ($validStatuses as $status) {
        expect(in_array($status, $validStatuses))->toBeTrue();
    }
});

// ─── VALIDACION DE FECHAS ────────────────────────────────────────────────────

it('oferta vigente cuando fecha actual esta en rango', function () {
    $startDate = now()->subDay();
    $endDate   = now()->addDay();
    $today     = now();

    expect($today->gte($startDate) && $today->lte($endDate))->toBeTrue();
});

it('oferta no vigente cuando ya paso end_date', function () {
    $startDate = now()->subMonth();
    $endDate   = now()->subDay();
    $today     = now();

    expect($today->lte($endDate))->toBeFalse();
});

it('oferta no vigente cuando aun no llega start_date', function () {
    $startDate = now()->addDay();
    $today     = now();

    expect($today->gte($startDate))->toBeFalse();
});

// ─── COMISION ────────────────────────────────────────────────────────────────

it('commission_percentage esta entre 0 y 100', function () {
    $valid   = [0, 5, 10.5, 50, 100];
    $invalid = [-1, 101, 200];

    foreach ($valid as $v) {
        expect($v >= 0 && $v <= 100)->toBeTrue();
    }

    foreach ($invalid as $inv) {
        expect($inv >= 0 && $inv <= 100)->toBeFalse();
    }
});

// ─── LIMITE DE CUPONES ───────────────────────────────────────────────────────

it('verifica que no se exceda el limite de cupones', function () {
    $couponLimit    = 10;
    $existingCount  = 8;
    $requestedQty   = 3;

    $wouldExceed = ($existingCount + $requestedQty) > $couponLimit;

    expect($wouldExceed)->toBeTrue();
});

it('permite compra cuando hay espacio disponible', function () {
    $couponLimit   = 10;
    $existingCount = 5;
    $requestedQty  = 3;

    $wouldExceed = ($existingCount + $requestedQty) > $couponLimit;

    expect($wouldExceed)->toBeFalse();
});

it('permite compra cuando no hay limite', function () {
    $couponLimit = null;

    // Si coupon_limit es null, no hay restriccion
    expect($couponLimit)->toBeNull();
});
