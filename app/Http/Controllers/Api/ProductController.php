<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductIndexRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    /**
     * GET /api/products
     * Recherche, filtres, tri et pagination.
     */
    public function index(ProductIndexRequest $request)
    {
        $filters = $request->validated();

        $query = Product::query()
            ->with('category');

        // Recherche dans le nom et la description.
        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filtrer par catégorie.
        if (!empty($filters['category_id'])) {
            $query->where(
                'category_id',
                $filters['category_id']
            );
        }

        // Prix minimum.
        if (
            isset($filters['min_price'])
            && $filters['min_price'] !== null
        ) {
            $query->where(
                'price',
                '>=',
                $filters['min_price']
            );
        }

        // Prix maximum.
        if (
            isset($filters['max_price'])
            && $filters['max_price'] !== null
        ) {
            $query->where(
                'price',
                '<=',
                $filters['max_price']
            );
        }

        // Trier les produits.
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';

        $query->orderBy($sortBy, $sortOrder)
            ->orderBy('id', 'desc');

        // Pagination.
        $perPage = $filters['per_page'] ?? 12;

        $products = $query
            ->paginate($perPage)
            ->withQueryString();

        return response()->json($products, 200);
    }

    /**
     * POST /api/products
     */
    public function store(StoreProductRequest $request)
    {
        $product = Product::create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Produit créé avec succès.',
            'data' => $product,
        ], 201);
    }

    /**
     * GET /api/products/{product}
     */
    public function show(Product $product)
    {
        Gate::authorize('view', $product);

        return response()->json(
            $product->load('category'),
            200
        );
    }

    /**
     * PUT/PATCH /api/products/{product}
     */
    public function update(
        UpdateProductRequest $request,
        Product $product
    ) {
        $product->update(
            $request->validated()
        );

        return response()->json([
            'message' => 'Produit modifié avec succès.',
            'data' => $product->load('category'),
        ], 200);
    }

    /**
     * DELETE /api/products/{product}
     */
    public function destroy(Product $product)
    {
        Gate::authorize('delete', $product);

        $product->delete();

        return response()->json([
            'message' => 'Produit supprimé avec succès.',
        ], 200);
    }
}
