<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CouponResource;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminCouponController extends Controller
{
    /**
     * Listar cupones.
     * Admin: todos. Empresa: solo los de sus ofertas.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Coupon::with('offer.company', 'purchase.client');

        if ($user->hasRole('empresa') && $user->company) {
            $query->whereHas('offer', function ($q) use ($user) {
                $q->where('company_id', $user->company->id);
            });
        }

        $coupons = $query->orderBy('created_at', 'desc')->get();

        return CouponResource::collection($coupons);
    }

    /**
     * Canjear (redimir) un cupón por su código.
     */
    public function redeem(Request $request)
    {
        Gate::authorize('canjear-cupon');

        $validated = $request->validate([
            'code' => 'required|string|exists:coupons,code',
        ]);

        $coupon = Coupon::where('code', $validated['code'])->with('offer.company')->first();

        if (!$coupon) {
            return response()->json(['message' => 'Cupón no encontrado'], 404);
        }

        // Verificar que la empresa puede canjear este cupón
        $user = $request->user();
        if ($user->hasRole('empresa') && $user->company) {
            if ($coupon->offer->company_id !== $user->company->id) {
                return response()->json([
                    'message' => 'No puedes canjear cupones de otra empresa',
                ], 403);
            }
        }

        if ($coupon->status !== 'available') {
            return response()->json([
                'message' => 'Este cupón ya fue canjeado o no está disponible',
            ], 400);
        }

        if ($coupon->expiration_date && now()->gt($coupon->expiration_date)) {
            return response()->json([
                'message' => 'Este cupón ha expirado',
            ], 400);
        }

        $coupon->update(['status' => 'redeemed']);

        return response()->json([
            'message' => 'Cupón canjeado exitosamente',
            'coupon' => new CouponResource($coupon),
        ]);
    }
}
