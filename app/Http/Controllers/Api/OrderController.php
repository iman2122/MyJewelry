<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderIndexRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    /**
     * GET /api/orders
     * Pagination, filtres et tri.
     * Admin : toutes les commandes.
     * Client : ses propres commandes uniquement.
     */
    public function index(OrderIndexRequest $request)
    {
        Gate::authorize('viewAny', Order::class);

        $filters = $request->validated();

        $user = $request->user();

        $query = Order::query()
            ->with('items.product:id,name');

        // Sécurité : limiter les commandes du client.
        if ($user->role !== 'admin') {
            $query->where('user_id', $user->id);
        } else {
            // L'administrateur peut voir les informations des clients.
            $query->with('user:id,name,email');

            // Filtrer par client.
            if (!empty($filters['user_id'])) {
                $query->where(
                    'user_id',
                    $filters['user_id']
                );
            }
        }

        // Filtrer par statut.
        if (!empty($filters['status'])) {
            $query->where(
                'status',
                $filters['status']
            );
        }

        // Date de début.
        if (!empty($filters['date_from'])) {
            $query->whereDate(
                'created_at',
                '>=',
                $filters['date_from']
            );
        }

        // Date de fin.
        if (!empty($filters['date_to'])) {
            $query->whereDate(
                'created_at',
                '<=',
                $filters['date_to']
            );
        }

        // Tri.
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';

        $query->orderBy($sortBy, $sortOrder)
            ->orderBy('id', 'desc');

        // Pagination.
        $perPage = $filters['per_page'] ?? 10;

        $orders = $query
            ->paginate($perPage)
            ->withQueryString();

        return response()->json($orders, 200);
    }

    /**
     * POST /api/orders
     * Créer une commande depuis le panier connecté.
     */
    public function store(StoreOrderRequest $request)
    {
        $user = $request->user();

        $order = DB::transaction(function () use ($user) {

            $cart = $user->cart()
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                abort(422, 'Votre panier est vide.');
            }

            $cartItems = $cart->items()
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                abort(422, 'Votre panier est vide.');
            }

            $orderItemsData = [];
            $totalCents = 0;

            foreach ($cartItems as $cartItem) {

                $product = Product::whereKey($cartItem->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    abort(422, 'Un produit du panier est introuvable.');
                }

                if ($cartItem->quantity < 1) {
                    abort(422, 'Quantité de produit invalide.');
                }

                if ($product->stock < $cartItem->quantity) {
                    abort(
                        422,
                        'Stock insuffisant pour le produit : ' . $product->name
                    );
                }

                $unitPriceCents = (int) round(
                    (float) $product->price * 100
                );

                $lineTotalCents = $unitPriceCents * $cartItem->quantity;

                $totalCents += $lineTotalCents;

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => number_format(
                        $unitPriceCents / 100,
                        2,
                        '.',
                        ''
                    ),
                ];

                $product->decrement('stock', $cartItem->quantity);
            }

            $order = Order::create([
                'user_id' => $user->id,
                'total' => number_format(
                    $totalCents / 100,
                    2,
                    '.',
                    ''
                ),
                'status' => 'pending',
            ]);

            foreach ($orderItemsData as $item) {
                $order->items()->create($item);
            }

            $cart->items()->delete();

            return $order;
        }, 3);

        return response()->json([
            'message' => 'Commande créée avec succès.',
            'order' => $order->load('items.product:id,name'),
        ], 201);
    }

    /**
     * GET /api/orders/{order}
     */
    public function show(Request $request, Order $order)
    {
        Gate::authorize('view', $order);

        $order->load('items.product:id,name');

        if ($request->user()->role === 'admin') {
            $order->load('user:id,name,email');
        }

        return response()->json($order, 200);
    }

    /**
     * PUT/PATCH /api/orders/{order}
     */
    public function update(
        UpdateOrderRequest $request,
        Order $order
    ) {
        Gate::authorize('update', $order);

        $data = $request->validated();

        $order->update([
            'status' => $data['status'],
        ]);

        return response()->json([
            'message' => 'Commande modifiée avec succès.',
            'order' => $order,
        ], 200);
    }

    /**
     * DELETE /api/orders/{order}
     * Supprimer une commande en attente.
     */
    public function destroy(Order $order)
    {
        Gate::authorize('delete', $order);

        DB::transaction(function () use ($order) {

            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending') {
                abort(
                    409,
                    'Seules les commandes en attente peuvent être supprimées.'
                );
            }

            foreach ($order->items as $item) {

                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            $order->items()->delete();
            $order->delete();
        });

        return response()->json([
            'message' => 'Commande supprimée et stock restauré.',
        ], 200);
    }
}
