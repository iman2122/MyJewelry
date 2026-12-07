<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class LegacyProductController extends Controller
{
    // Afficher tous les produits
    public function index()
    {
        $products = Product::with('category')->get();

        return view('products.index', compact('products'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    // Valider et enregistrer un produit
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Produit créé avec succès !');
    }

    // Afficher les produits d'une catégorie
    public function byCategory(Category $category)
    {
        $products = $category->products;

        return view('products.by-category', compact('category', 'products'));
    }
}

