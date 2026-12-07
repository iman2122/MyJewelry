<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class TestEcommerceController extends Controller
{
    public function index(): JsonResponse
    {
        // 1. Récupérer tous les produits
        $products = Product::with('category')->get();

        // 2. Récupérer un produit par son identifiant
        $product = Product::with('category')->find(1);

        // 3. Récupérer la catégorie d'un produit
        $category = $product?->category;

        // 4. Récupérer tous les produits d'une catégorie
        $categoryProducts = Category::with('products')->find(1)?->products;

        // 5. Récupérer le panier d'un utilisateur
        $user = User::with(['cart.items.product', 'orders'])->find(1);
        $cart = $user?->cart;

        // 6. Récupérer les lignes du panier
        $cartItems = $cart?->items()->with('product')->get();

        // 7. Récupérer les commandes d'un utilisateur
        $orders = $user?->orders;

        return response()->json([
            'all_products' => $products,
            'product_1' => $product,
            'product_category' => $category,
            'category_1_products' => $categoryProducts,
            'user_cart' => $cart,
            'cart_items' => $cartItems,
            'user_orders' => $orders,
        ]);
    }
}
