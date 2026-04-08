<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OfferController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\Admin\AdminCategoryController;
use App\Http\Controllers\Api\Admin\AdminCompanyController;
use App\Http\Controllers\Api\Admin\AdminOfferController;
use App\Http\Controllers\Api\Admin\AdminClientController;
use App\Http\Controllers\Api\Admin\AdminCouponController;

// ─── Rutas Públicas ───
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/offers', [OfferController::class, 'index']);

// ─── Rutas Autenticadas (cualquier usuario) ───
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // ─── Rutas para Clientes ───
    Route::middleware('role:cliente')->group(function () {
        Route::post('/purchases', [PurchaseController::class, 'store']);
        Route::get('/my-coupons', [CouponController::class, 'index']);
    });

    // ─── Rutas para Empresas ───
    Route::middleware('role:empresa')->prefix('empresa')->group(function () {
        Route::get('/offers', [AdminOfferController::class, 'index']);
        Route::post('/offers', [AdminOfferController::class, 'store']);
        Route::put('/offers/{offer}', [AdminOfferController::class, 'update']);
        Route::get('/coupons', [AdminCouponController::class, 'index']);
        Route::post('/coupons/redeem', [AdminCouponController::class, 'redeem']);
    });

    // ─── Rutas de Administración ───
    Route::middleware('role:admin')->prefix('admin')->group(function () {

        // CRUD Categorías
        Route::get('/categories', [AdminCategoryController::class, 'index']);
        Route::post('/categories', [AdminCategoryController::class, 'store']);
        Route::put('/categories/{category}', [AdminCategoryController::class, 'update']);
        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy']);

        // CRUD Empresas
        Route::get('/companies', [AdminCompanyController::class, 'index']);
        Route::get('/companies/{company}', [AdminCompanyController::class, 'show']);
        Route::post('/companies', [AdminCompanyController::class, 'store']);
        Route::put('/companies/{company}', [AdminCompanyController::class, 'update']);
        Route::delete('/companies/{company}', [AdminCompanyController::class, 'destroy']);

        // CRUD Ofertas + Aprobar/Rechazar
        Route::get('/offers', [AdminOfferController::class, 'index']);
        Route::get('/offers/{offer}', [AdminOfferController::class, 'show']);
        Route::post('/offers', [AdminOfferController::class, 'store']);
        Route::put('/offers/{offer}', [AdminOfferController::class, 'update']);
        Route::delete('/offers/{offer}', [AdminOfferController::class, 'destroy']);
        Route::patch('/offers/{offer}/approve', [AdminOfferController::class, 'approve']);
        Route::patch('/offers/{offer}/reject', [AdminOfferController::class, 'reject']);

        // Clientes (solo lectura)
        Route::get('/clients', [AdminClientController::class, 'index']);
        Route::get('/clients/{client}', [AdminClientController::class, 'show']);

        // Cupones
        Route::get('/coupons', [AdminCouponController::class, 'index']);
        Route::post('/coupons/redeem', [AdminCouponController::class, 'redeem']);
    });
});
