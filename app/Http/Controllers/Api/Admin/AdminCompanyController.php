<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminCompanyController extends Controller
{
    /**
     * Listar todas las empresas con su categoría.
     */
    public function index()
    {
        Gate::authorize('gestionar-empresas');

        $companies = Company::with('category')->get();
        return CompanyResource::collection($companies);
    }

    /**
     * Ver detalle de una empresa.
     */
    public function show(Company $company)
    {
        $this->authorize('view', $company);

        $company->load('category', 'offers');
        return new CompanyResource($company);
    }

    /**
     * Crear una nueva empresa.
     */
    public function store(Request $request)
    {
        Gate::authorize('gestionar-empresas');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:companies,code',
            'address' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'commission_percentage' => 'required|numeric|min:0|max:100',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $company = Company::create($validated);
        $company->load('category');

        return response()->json([
            'message' => 'Empresa creada exitosamente',
            'company' => new CompanyResource($company),
        ], 201);
    }

    /**
     * Actualizar una empresa existente.
     */
    public function update(Request $request, Company $company)
    {
        Gate::authorize('gestionar-empresas');

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|max:10|unique:companies,code,' . $company->id,
            'address' => 'sometimes|string|max:255',
            'contact_name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'email' => 'sometimes|email|max:255',
            'commission_percentage' => 'sometimes|numeric|min:0|max:100',
            'category_id' => 'sometimes|exists:categories,id',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $company->update($validated);
        $company->load('category');

        return response()->json([
            'message' => 'Empresa actualizada exitosamente',
            'company' => new CompanyResource($company),
        ]);
    }

    /**
     * Eliminar una empresa.
     */
    public function destroy(Company $company)
    {
        Gate::authorize('gestionar-empresas');

        $company->delete();

        return response()->json([
            'message' => 'Empresa eliminada exitosamente',
        ]);
    }
}
