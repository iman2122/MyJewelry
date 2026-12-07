<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Récupérer ou créer le panier de l'utilisateur connecté.
     */
    private function getCart(): Cart
    {
        return request()->user()->cart()->firstOrCreate([]);
    }

    /**
     * Afficher le panier.
     */
    public function index()
    {
        $cart = $this->getCart();

        $cart->load('items.product');

        $total = $cart->getTotalPrice();

        return view('cart.index', compact('cart', 'total'));
    }

    /**
     * Ajouter un produit au panier.
     */
    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {
            $cart = $this->getCart();

            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($validated['product_id']);

            $item = $cart->items()
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            $newQuantity = ($item?->quantity ?? 0)
                + $validated['quantity'];

            if ($newQuantity > $product->stock) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stock insuffisant pour ce produit.',
                ]);
            }

            if ($item) {
                $item->update(['quantity' => $newQuantity]);
            } else {
                $cart->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $validated['quantity'],
                ]);
            }
        });

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produit ajouté au panier !');
    }

    /**
     * Modifier la quantité d'un article.
     */
    public function update(Request $request, CartItem $item)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->getCart();

        abort_unless($item->cart_id === $cart->id, 404);

        $product = $item->product;

        if ($validated['quantity'] > $product->stock) {
            return back()->withErrors([
                'quantity' => 'Stock insuffisant pour cette quantité.',
            ]);
        }

        $item->update([
            'quantity' => $validated['quantity'],
        ]);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Quantité modifiée avec succès !');
    }

    /**
     * Supprimer un article du panier.
     */
    public function remove(CartItem $item)
    {
        $cart = $this->getCart();

        abort_unless($item->cart_id === $cart->id, 404);

        $item->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produit supprimé du panier !');
    }

    /**
     * Vider le panier.
     */
    public function clear()
    {
        $cart = $this->getCart();

        $cart->items()->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Panier vidé avec succès !');
    }
}
