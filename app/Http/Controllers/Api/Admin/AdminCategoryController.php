<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AdminCategoryController extends Controller
{
    /**
     * Listar todas las categorías.
     */
    public function index()
    {
        $categories = Category::all();
        return CategoryResource::collection($categories);
    }

    /**
     * Crear una nueva categoría.
     */
    public function store(Request $request)
    {
        Gate::authorize('acceso-admin');

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        $category = Category::create($validated);

        return response()->json([
            'message' => 'Categoría creada exitosamente',
            'category' => new CategoryResource($category),
        ], 201);
    }

    /**
     * Actualizar una categoría existente.
     */
    public function update(Request $request, Category $category)
    {
        Gate::authorize('acceso-admin');

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update($validated);

        return response()->json([
            'message' => 'Categoría actualizada exitosamente',
            'category' => new CategoryResource($category),
        ]);
    }

    /**
     * Eliminar una categoría.
     */
    public function destroy(Category $category)
    {
        Gate::authorize('acceso-admin');

        $category->delete();

        return response()->json([
            'message' => 'Categoría eliminada exitosamente',
        ]);
    }
}
