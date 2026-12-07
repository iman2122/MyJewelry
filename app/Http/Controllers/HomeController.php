<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Récupérer les 3 premières catégories
        $categories = Category::withCount('products')
            ->orderBy('name')
            ->take(3)
            ->get();

        // Récupérer les 6 derniers produits
        $products = Product::with('category')
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('categories', 'products'));
    }
}
