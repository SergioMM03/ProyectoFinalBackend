<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OfferResource;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminOfferController extends Controller
{
    /**
     * Listar todas las ofertas (admin ve todas, empresa solo las suyas).
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Offer::with('company.category');

        // Si es empresa, solo ver las ofertas de su compañía
        if ($user->hasRole('empresa') && $user->company) {
            $query->where('company_id', $user->company->id);
        }

        $offers = $query->orderBy('created_at', 'desc')->get();

        return OfferResource::collection($offers);
    }

    /**
     * Crear una nueva oferta.
     */
    public function store(Request $request)
    {
        Gate::authorize('gestionar-ofertas');

        $user = $request->user();

        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'title' => 'required|string|max:255',
            'regular_price' => 'required|numeric|min:0',
            'offer_price' => 'required|numeric|min:0|lt:regular_price',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'limit_date' => 'required|date|after:end_date',
            'coupon_limit' => 'nullable|integer|min:1',
            'description' => 'required|string',
            'details' => 'nullable|string',
        ]);

        // Si es empresa, verificar que la oferta sea para su propia compañía
        if ($user->hasRole('empresa') && $user->company) {
            if ((int)$validated['company_id'] !== $user->company->id) {
                return response()->json([
                    'message' => 'No puedes crear ofertas para otra empresa',
                ], 403);
            }
        }

        // Las ofertas creadas por empresa inician como 'pending', admin como 'approved'
        $validated['status'] = $user->hasRole('admin') ? 'approved' : 'pending';

        $offer = Offer::create($validated);
        $offer->load('company.category');

        return response()->json([
            'message' => 'Oferta creada exitosamente',
            'offer' => new OfferResource($offer),
        ], 201);
    }

    /**
     * Ver detalle de una oferta.
     */
    public function show(Offer $offer)
    {
        $this->authorize('view', $offer);

        $offer->load('company.category');
        return new OfferResource($offer);
    }

    /**
     * Actualizar una oferta existente.
     */
    public function update(Request $request, Offer $offer)
    {
        $this->authorize('update', $offer);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'regular_price' => 'sometimes|numeric|min:0',
            'offer_price' => 'sometimes|numeric|min:0',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date',
            'limit_date' => 'sometimes|date',
            'coupon_limit' => 'nullable|integer|min:1',
            'description' => 'sometimes|string',
            'details' => 'nullable|string',
        ]);

        $offer->update($validated);
        $offer->load('company.category');

        return response()->json([
            'message' => 'Oferta actualizada exitosamente',
            'offer' => new OfferResource($offer),
        ]);
    }

    /**
     * Eliminar una oferta.
     */
    public function destroy(Offer $offer)
    {
        $this->authorize('delete', $offer);

        $offer->delete();

        return response()->json([
            'message' => 'Oferta eliminada exitosamente',
        ]);
    }

    /**
     * Aprobar una oferta (solo admin).
     */
    public function approve(Offer $offer)
    {
        Gate::authorize('aprobar-ofertas');

        $offer->update(['status' => 'approved']);

        return response()->json([
            'message' => 'Oferta aprobada exitosamente',
            'offer' => new OfferResource($offer->load('company.category')),
        ]);
    }

    /**
     * Rechazar una oferta (solo admin).
     */
    public function reject(Offer $offer)
    {
        Gate::authorize('aprobar-ofertas');

        $offer->update(['status' => 'rejected']);

        return response()->json([
            'message' => 'Oferta rechazada',
            'offer' => new OfferResource($offer->load('company.category')),
        ]);
    }
}
