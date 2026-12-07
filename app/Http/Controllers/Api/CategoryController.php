<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryIndexRequest;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    /**
     * GET /api/categories
     * Recherche, tri et pagination.
     */
    public function index(CategoryIndexRequest $request)
    {
        $filters = $request->validated();

        $query = Category::query();

        // Recherche par nom.
        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where('name', 'like', "%{$search}%");
        }

        // Tri.
        $sortBy = $filters['sort_by'] ?? 'name';
        $sortOrder = $filters['sort_order'] ?? 'asc';

        $query->orderBy($sortBy, $sortOrder)
            ->orderBy('id', 'asc');

        // Pagination.
        $perPage = $filters['per_page'] ?? 12;

        $categories = $query
            ->paginate($perPage)
            ->withQueryString();

        return response()->json($categories, 200);
    }

    /**
     * POST /api/categories
     */
    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Catégorie créée avec succès.',
            'data' => $category,
        ], 201);
    }

    /**
     * GET /api/categories/{category}
     */
    public function show(Category $category)
    {
        return response()->json($category, 200);
    }

    /**
     * PUT/PATCH /api/categories/{category}
     */
    public function update(
        UpdateCategoryRequest $request,
        Category $category
    ) {
        $category->update(
            $request->validated()
        );

        return response()->json([
            'message' => 'Catégorie modifiée avec succès.',
            'data' => $category,
        ], 200);
    }

    /**
     * DELETE /api/categories/{category}
     */
    public function destroy(Category $category)
    {
        Gate::authorize('manage-products');

        $category->delete();

        return response()->json([
            'message' => 'Catégorie supprimée avec succès.',
        ], 200);
    }
}
