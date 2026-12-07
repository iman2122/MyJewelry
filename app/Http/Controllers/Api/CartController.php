<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\AddCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * GET /api/carts
     * Afficher le panier de l'utilisateur connecté.
     */
    public function index(Request $request)
    {
        $cart = $request->user()->cart()->firstOrCreate();

        $cart->load('items.product');

        return response()->json($cart, 200);
    }

    /**
     * GET /api/carts/{id}
     */
    public function show(Request $request, int $id)
    {
        $cart = Cart::query()
            ->where('user_id', $request->user()->id)
            ->with('items.product')
            ->findOrFail($id);

        return response()->json($cart, 200);
    }

    /**
     * POST /api/carts/{id}/items
     */
    public function addItem(AddCartItemRequest $request, int $id)
    {
        $data = $request->validated();

        $item = DB::transaction(function () use ($request, $id, $data) {

            // Vérifier que le panier appartient à l'utilisateur
            $cart = Cart::query()
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->findOrFail($id);

            // Récupérer et verrouiller le produit
            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($data['product_id']);

            // Chercher le produit dans le panier
            /** @var CartItem|null $item */
            $item = CartItem::query()
                ->where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            $currentQuantity = $item ? $item->quantity : 0;

            $newQuantity = $currentQuantity + $data['quantity'];

            // Vérifier le stock
            if ($newQuantity > $product->stock) {
                abort(422, 'Stock insuffisant pour ce produit.');
            }

            if ($item) {
                $item->update([
                    'quantity' => $newQuantity,
                ]);
            } else {
                $item = $cart->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $data['quantity'],
                ]);
            }

            /** @var CartItem $item */
            return $item->load('product');
        }, 3);

        return response()->json([
            'message' => 'Produit ajouté au panier avec succès.',
            'item' => $item,
        ], 201);
    }

    /**
     * PUT /api/carts/{id}/items/{itemId}
     */
    public function updateItem(
        UpdateCartItemRequest $request,
        int $id,
        int $itemId
    ) {
        $data = $request->validated();

        $item = DB::transaction(function () use (
            $request,
            $id,
            $itemId,
            $data
        ) {
            // Vérifier la propriété du panier
            $cart = Cart::query()
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->findOrFail($id);

            // Récupérer l'article du panier
            /** @var CartItem $item */
            $item = CartItem::query()
                ->where('cart_id', $cart->id)
                ->whereKey($itemId)
                ->lockForUpdate()
                ->firstOrFail();

            // Récupérer et verrouiller le produit
            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($item->product_id);

            // Vérifier le stock disponible
            if ($data['quantity'] > $product->stock) {
                abort(422, 'Stock insuffisant pour cette quantité.');
            }

            $item->update([
                'quantity' => $data['quantity'],
            ]);

            return $item->load('product');
        }, 3);

        return response()->json([
            'message' => 'Quantité modifiée avec succès.',
            'item' => $item,
        ], 200);
    }

    /**
     * DELETE /api/carts/{id}/items/{itemId}
     */
    public function removeItem(
        Request $request,
        int $id,
        int $itemId
    ) {
        $cart = Cart::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        /** @var CartItem $item */
        $item = CartItem::query()
            ->where('cart_id', $cart->id)
            ->whereKey($itemId)
            ->firstOrFail();

        $item->delete();

        return response()->json([
            'message' => 'Produit supprimé du panier avec succès.',
        ], 200);
    }
}
