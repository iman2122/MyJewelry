<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\StoreOrderItemRequest;
use App\Http\Requests\UpdateOrderItemRequest;
use App\Http\Requests\OrderItemIndexRequest;
class OrderItemController extends Controller
{
    /**
     * Recalculer le total d'une commande.
     */
    private function recalculateOrderTotal(Order $order): void
    {
        $total = $order->items()
            ->selectRaw(
                'COALESCE(SUM(quantity * unit_price), 0) as total'
            )
            ->value('total');

        $order->update([
            'total' => $total,
        ]);
    }

    /**
     * Vérifier que l'utilisateur est administrateur.
     */
    private function authorizeAdmin(Request $request): void
    {
        abort_unless(
            $request->user()->role === 'admin',
            403,
            'Accès réservé à l administrateur.'
        );
    }

    
/**
 * GET /api/order-items
 * Recherche, filtres, tri et pagination.
 *
 * Admin : tous les articles.
 * Client : articles de ses propres commandes.
 */
public function index(OrderItemIndexRequest $request)
{
    Gate::authorize('viewAny', Order::class);

    $filters = $request->validated();

    $user = $request->user();

    $query = OrderItem::query()
        ->with([
            'product:id,name,price',
            'order:id,user_id,total,status,created_at',
        ]);

    // Sécurité : le client ne voit que ses propres articles.
    if ($user->role !== 'admin') {

        $query->whereHas('order', function ($subQuery) use ($user) {
            $subQuery->where('user_id', $user->id);
        });

    } else {

        // L'administrateur peut consulter les informations du client.
        $query->with('order.user:id,name,email');

        // Filtrer par client.
        if (!empty($filters['user_id'])) {
            $query->whereHas('order', function ($subQuery) use ($filters) {
                $subQuery->where('user_id', $filters['user_id']);
            });
        }
    }

    // Filtrer par commande.
    if (!empty($filters['order_id'])) {
        $query->where('order_id', $filters['order_id']);
    }

    // Filtrer par produit.
    if (!empty($filters['product_id'])) {
        $query->where('product_id', $filters['product_id']);
    }

    // Recherche dans le nom ou la description du produit.
    if (!empty($filters['search'])) {

        $search = $filters['search'];

        $query->whereHas('product', function ($subQuery) use ($search) {
            $subQuery->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    // Filtrer par statut de la commande.
    if (!empty($filters['status'])) {
        $query->whereHas('order', function ($subQuery) use ($filters) {
            $subQuery->where('status', $filters['status']);
        });
    }

    // Filtrer par période de création de la commande.
    if (!empty($filters['date_from'])) {
        $query->whereHas('order', function ($subQuery) use ($filters) {
            $subQuery->whereDate(
                'created_at',
                '>=',
                $filters['date_from']
            );
        });
    }

    if (!empty($filters['date_to'])) {
        $query->whereHas('order', function ($subQuery) use ($filters) {
            $subQuery->whereDate(
                'created_at',
                '<=',
                $filters['date_to']
            );
        });
    }

    // Tri.
    $sortBy = $filters['sort_by'] ?? 'created_at';
    $sortOrder = $filters['sort_order'] ?? 'desc';

    $query->orderBy($sortBy, $sortOrder)
        ->orderBy('id', 'desc');

    // Pagination.
    $perPage = $filters['per_page'] ?? 10;

    $orderItems = $query
        ->paginate($perPage)
        ->withQueryString();

    return response()->json($orderItems, 200);
}


    /**
     * POST /api/order-items
     * Ajouter manuellement un article : admin uniquement.
     */
    public function store(StoreOrderItemRequest  $request)
    {
        $data = $request->validated();

        $orderItem = DB::transaction(function () use ($data) {

            $order = Order::whereKey($data['order_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending') {
                abort(409, 'Impossible de modifier une commande déjà traitée.');
            }

            $product = Product::whereKey($data['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($product->stock < $data['quantity']) {
                abort(422, 'Stock insuffisant pour ce produit.');
            }

            $orderItem = $order->items()->create([
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
                'unit_price' => $product->price,
            ]);

            $product->decrement('stock', $data['quantity']);

            $this->recalculateOrderTotal($order);

            return $orderItem->load('product');
        }, 3);

        return response()->json([
            'message' => 'Article ajouté à la commande avec succès.',
            'data' => $orderItem,
        ], 201);
    }

    /**
     * GET /api/order-items/{id}
     * Consulter un article.
     */
    public function show(Request $request, int $id)
    {
        $orderItem = OrderItem::with('order', 'product')
            ->findOrFail($id);

        Gate::authorize('view', $orderItem->order);

        return response()->json($orderItem, 200);
    }

    /**
     * PUT/PATCH /api/order-items/{id}
     * Modifier la quantité : admin uniquement.
     */
    public function update(UpdateOrderItemRequest  $request, int $id)
    {
        $data = $request->validated();

        $orderItem = DB::transaction(function () use ($id, $data) {

            $orderItem = OrderItem::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $order = Order::whereKey($orderItem->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending') {
                abort(409, 'Impossible de modifier une commande déjà traitée.');
            }

            $product = Product::whereKey($orderItem->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            $difference = $data['quantity'] - $orderItem->quantity;

            // Si la quantité augmente, vérifier le stock
            if ($difference > 0) {

                if ($product->stock < $difference) {
                    abort(422, 'Stock insuffisant pour cette quantité.');
                }

                $product->decrement('stock', $difference);
            }

            // Si la quantité diminue, restaurer le stock
            if ($difference < 0) {
                $product->increment('stock', abs($difference));
            }

            $orderItem->update([
                'quantity' => $data['quantity'],
            ]);

            $this->recalculateOrderTotal($order);

            return $orderItem->load('product');
        }, 3);

        return response()->json([
            'message' => 'Article modifié avec succès.',
            'data' => $orderItem,
        ], 200);
    }

    /**
     * DELETE /api/order-items/{id}
     * Supprimer un article : admin uniquement.
     */
    public function destroy(Request $request, int $id)
    {
        $this->authorizeAdmin($request);

        DB::transaction(function () use ($id) {

            $orderItem = OrderItem::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $order = Order::whereKey($orderItem->order_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== 'pending') {
                abort(409, 'Impossible de modifier une commande déjà traitée.');
            }

            $product = Product::whereKey($orderItem->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Restaurer le stock
            $product->increment('stock', $orderItem->quantity);

            $orderItem->delete();

            // Recalculer le total
            $this->recalculateOrderTotal($order);
        }, 3);

        return response()->json([
            'message' => 'Article supprimé et stock restauré avec succès.',
        ], 200);
    }
}

