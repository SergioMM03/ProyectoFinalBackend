<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Models\Offer;
use App\Models\Company;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Purchase;
use App\Policies\OfferPolicy;
use App\Policies\CompanyPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\CouponPolicy;
use App\Policies\PurchasePolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ─── Registrar Policies ───
        Gate::policy(Offer::class, OfferPolicy::class);
        Gate::policy(Company::class, CompanyPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
        Gate::policy(Coupon::class, CouponPolicy::class);
        Gate::policy(Purchase::class, PurchasePolicy::class);

        // ─── Gates personalizados ───

        /**
         * Gate: acceso-admin
         * Permite acceso solo a usuarios con rol de administrador.
         * Uso: Gate::allows('acceso-admin')
         */
        Gate::define('acceso-admin', function (User $user) {
            return $user->hasRole('admin');
        });

        /**
         * Gate: acceso-empresa
         * Permite acceso a usuarios con rol de empresa.
         * Uso: Gate::allows('acceso-empresa')
         */
        Gate::define('acceso-empresa', function (User $user) {
            return $user->hasRole('empresa');
        });

        /**
         * Gate: acceso-cliente
         * Permite acceso a usuarios con rol de cliente.
         * Uso: Gate::allows('acceso-cliente')
         */
        Gate::define('acceso-cliente', function (User $user) {
            return $user->hasRole('cliente');
        });

        /**
         * Gate: gestionar-ofertas
         * Admin puede gestionar todas, empresa solo las de su compañía.
         */
        Gate::define('gestionar-ofertas', function (User $user) {
            return $user->hasRole('admin') || $user->hasRole('empresa');
        });

        /**
         * Gate: aprobar-ofertas
         * Solo admin puede aprobar o rechazar ofertas.
         */
        Gate::define('aprobar-ofertas', function (User $user) {
            return $user->hasRole('admin');
        });

        /**
         * Gate: gestionar-empresas
         * Solo admin puede crear/editar/eliminar empresas.
         */
        Gate::define('gestionar-empresas', function (User $user) {
            return $user->hasRole('admin');
        });

        /**
         * Gate: ver-reportes
         * Admin ve todos los reportes, empresa solo los de su compañía.
         */
        Gate::define('ver-reportes', function (User $user) {
            return $user->hasRole('admin') || $user->hasRole('empresa');
        });

        /**
         * Gate: canjear-cupon
         * Solo empresa puede canjear cupones de sus ofertas.
         */
        Gate::define('canjear-cupon', function (User $user) {
            return $user->hasRole('admin') || $user->hasRole('empresa');
        });

        /**
         * Super admin bypass: el admin puede hacer todo.
         */
        Gate::before(function (User $user, string $ability) {
            if ($user->hasRole('admin')) {
                return true;
            }
        });
    }
}
