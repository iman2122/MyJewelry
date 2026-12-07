<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * Afficher la page de confirmation avant la commande.
     */
    public function checkout(Request $request)
    {
        $cart = $request->user()->cart()->firstOrCreate([]);

        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => 'Votre panier est vide.']);
        }

        $total = $cart->getTotalPrice();

        return view('orders.checkout', compact('cart', 'total'));
    }

    /**
     * Créer une commande à partir du panier.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $order = DB::transaction(function () use ($user) {

            // Verrouiller le panier pendant la création de la commande.
            $cart = $user->cart()
                ->lockForUpdate()
                ->firstOrCreate([]);

            $items = $cart->items()
                ->lockForUpdate()
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Votre panier est vide.',
                ]);
            }

            $totalCents = 0;
            $orderItems = [];

            foreach ($items as $item) {

                // Verrouiller chaque produit pour vérifier son stock.
                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    throw ValidationException::withMessages([
                        'cart' => 'Un produit de votre panier n’existe plus.',
                    ]);
                }

                if ($item->quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "Stock insuffisant pour le produit : {$product->name}.",
                    ]);
                }

                $unitPriceCents = (int) round((float) $product->price * 100);

                $totalCents += $unitPriceCents * $item->quantity;

                $orderItems[] = [
                    'product' => $product,
                    'quantity' => $item->quantity,
                    'unit_price' => $product->price,
                ];
            }

            // Créer la commande.
            $order = Order::create([
    'user_id' => $user->id,
    'total' => number_format($totalCents / 100, 2, '.', ''),
    'status' => 'pending',
    'payment_method' => 'cash_on_delivery',
    'payment_status' => 'pending',
               ]);

            // Créer les lignes et diminuer le stock.
            foreach ($orderItems as $orderItem) {

                $order->items()->create([
                    'product_id' => $orderItem['product']->id,
                    'quantity' => $orderItem['quantity'],
                    'unit_price' => $orderItem['unit_price'],
                ]);

                $orderItem['product']->decrement(
                    'stock',
                    $orderItem['quantity']
                );
            }

            // Vider le panier seulement après la création réussie.
            $cart->items()->delete();

            return $order;
        });

        return redirect()
    ->route('web.orders.show', $order)
    ->with('success', 'Votre commande a été créée avec succès !');
    }

    /**
     * Afficher l'historique des commandes du client connecté.
     */
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Afficher toutes les commandes pour l'administrateur.
     */
    public function adminIndex()
    {
        $orders = Order::with('user')
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Afficher les détails d'une commande pour l'administrateur.
     */
    public function adminShow(Order $order)
    {
        $order->load(['user', 'items.product']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Modifier le statut d'une commande et de son paiement.
     */
    public function adminUpdate(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => [
                'required',
                'in:pending,confirmed,shipped,delivered,cancelled',
            ],
            'payment_status' => [
                'required',
                'in:pending,paid',
            ],
        ]);

        $order->update($data);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'La commande a été mise à jour avec succès.');
    }

    /**
     * Afficher les détails d'une commande.
     */
    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }
}