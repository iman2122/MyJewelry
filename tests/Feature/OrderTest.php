
<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

/*
|--------------------------------------------------------------------------
| Order Feature Tests
|--------------------------------------------------------------------------
*/

/**
 * TEST 1 : Un visiteur ne peut pas consulter les commandes.
 */
test('a guest cannot access orders', function () {

    $response = $this->getJson('/api/orders');

    $response->assertUnauthorized();
});


/**
 * TEST 2 : Un visiteur ne peut pas créer une commande.
 */
test('a guest cannot create an order', function () {

    $response = $this->postJson('/api/orders', []);

    $response->assertUnauthorized();
});


/**
 * TEST 3 : Un client peut créer une commande depuis son panier.
 */
test('a customer can create an order from their cart', function () {

    $user = User::factory()->create();

    $cart = Cart::create([
        'user_id' => $user->id,
    ]);

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'price' => 100,
        'stock' => 10,
    ]);

    CartItem::create([
        'cart_id' => $cart->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/orders', []);

    $response
        ->assertCreated()
        ->assertJsonPath('message', 'Commande créée avec succès.')
        ->assertJsonPath('order.status', 'pending');

    $orderId = $response->json('order.id');

    // Vérifier le total calculé par le serveur.
    expect((float) $response->json('order.total'))
        ->toBe(200.0);

    // Vérifier la commande dans la base.
    $this->assertDatabaseHas('orders', [
        'id' => $orderId,
        'user_id' => $user->id,
        'status' => 'pending',
        'total' => 200,
    ]);

    // Vérifier la ligne de commande.
    $this->assertDatabaseHas('order_items', [
        'order_id' => $orderId,
        'product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => 100,
    ]);

    // Vérifier la diminution du stock.
    expect($product->fresh()->stock)->toBe(8);

    // Vérifier que le panier est vidé.
    $this->assertDatabaseMissing('cart_items', [
        'cart_id' => $cart->id,
        'product_id' => $product->id,
    ]);
});


/**
 * TEST 4 : Refuser une commande si le panier est vide.
 */
test('a customer cannot create an order with an empty cart', function () {

    $user = User::factory()->create();

    Cart::create([
        'user_id' => $user->id,
    ]);

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/orders', []);

    $response->assertUnprocessable();

    $this->assertDatabaseCount('orders', 0);
});


/**
 * TEST 5 : Refuser une commande si le stock est insuffisant.
 */
test('an order cannot be created when stock is insufficient', function () {

    $user = User::factory()->create();

    $cart = Cart::create([
        'user_id' => $user->id,
    ]);

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'price' => 100,
        'stock' => 2,
    ]);

    CartItem::create([
        'cart_id' => $cart->id,
        'product_id' => $product->id,
        'quantity' => 5,
    ]);

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/orders', []);

    $response->assertUnprocessable();

    // Vérifier le rollback de la transaction.
    $this->assertDatabaseCount('orders', 0);

    expect($product->fresh()->stock)->toBe(2);

    $this->assertDatabaseHas('cart_items', [
        'cart_id' => $cart->id,
        'product_id' => $product->id,
        'quantity' => 5,
    ]);
});


/**
 * TEST 6 : Le client ne peut pas transmettre
 * lui-même le propriétaire ou le total.
 */
test('a customer cannot submit protected order fields', function () {

    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/orders', [
        'user_id' => 999,
        'total' => 1,
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'user_id',
            'total',
        ]);

    $this->assertDatabaseCount('orders', 0);
});


/**
 * TEST 7 : Un client consulte uniquement ses commandes.
 */
test('a customer can only view their own orders', function () {

    $customer = User::factory()->create();

    $otherUser = User::factory()->create();

    $ownOrder = Order::create([
        'user_id' => $customer->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    Order::create([
        'user_id' => $otherUser->id,
        'total' => 300,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($customer);

    $response = $this->getJson('/api/orders');

    $response
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $ownOrder->id);
});


/**
 * TEST 8 : L'administrateur peut consulter toutes les commandes.
 */
test('an admin can view all orders', function () {

    $admin = User::factory()->create();

    $admin->role = 'admin';
    $admin->save();

    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    Order::create([
        'user_id' => $user1->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    Order::create([
        'user_id' => $user2->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($admin);

    $response = $this->getJson('/api/orders');

    $response
        ->assertOk()
        ->assertJsonCount(2, 'data');
});


/**
 * TEST 9 : Un client ne peut pas consulter
 * une commande appartenant à un autre client.
 */
test('a customer cannot view another users order', function () {

    $customer = User::factory()->create();

    $otherUser = User::factory()->create();

    $order = Order::create([
        'user_id' => $otherUser->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($customer);

    $response = $this->getJson(
        "/api/orders/{$order->id}"
    );

    $response->assertForbidden();
});


/**
 * TEST 10 : Un client ne peut pas modifier une commande.
 */
test('a customer cannot update an order', function () {

    $customer = User::factory()->create();

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($customer);

    $response = $this->patchJson(
        "/api/orders/{$order->id}",
        [
            'status' => 'processing',
        ]
    );

    $response->assertForbidden();

    expect($order->fresh()->status)->toBe('pending');
});


/**
 * TEST 11 : Un administrateur peut modifier
 * le statut d'une commande.
 */
test('an admin can update an order status', function () {

    $admin = User::factory()->create();

    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($admin);

    $response = $this->patchJson(
        "/api/orders/{$order->id}",
        [
            'status' => 'processing',
        ]
    );

    $response
        ->assertOk()
        ->assertJsonPath('order.status', 'processing');

    expect($order->fresh()->status)->toBe('processing');
});


/**
 * TEST 12 : Un administrateur ne peut pas modifier
 * directement le total d'une commande.
 */
test('an admin cannot directly modify an order total', function () {

    $admin = User::factory()->create();

    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($admin);

    $response = $this->patchJson(
        "/api/orders/{$order->id}",
        [
            'status' => 'processing',
            'total' => 1,
        ]
    );

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['total']);

    expect((float) $order->fresh()->total)->toBe(200.0);
});


/**
 * TEST 13 : Un client ne peut pas supprimer une commande.
 */
test('a customer cannot delete an order', function () {

    $customer = User::factory()->create();

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($customer);

    $response = $this->deleteJson(
        "/api/orders/{$order->id}"
    );

    $response->assertForbidden();

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
    ]);
});


/**
 * TEST 14 : Un administrateur peut supprimer
 * une commande en attente et restaurer le stock.
 */
test('an admin can delete a pending order and restore stock', function () {

    $admin = User::factory()->create();

    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'price' => 100,
        'stock' => 3,
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    $item = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => 100,
    ]);

    Sanctum::actingAs($admin);

    $response = $this->deleteJson(
        "/api/orders/{$order->id}"
    );

    $response
        ->assertOk()
        ->assertJson([
            'message' => 'Commande supprimée et stock restauré.',
        ]);

    $this->assertDatabaseMissing('orders', [
        'id' => $order->id,
    ]);

    $this->assertDatabaseMissing('order_items', [
        'id' => $item->id,
    ]);

    expect($product->fresh()->stock)->toBe(5);
});


/**
 * TEST 15 : Refuser la suppression d'une commande déjà traitée.
 */
test('an admin cannot delete a processed order', function () {

    $admin = User::factory()->create();

    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 200,
        'status' => 'processing',
    ]);

    Sanctum::actingAs($admin);

    $response = $this->deleteJson(
        "/api/orders/{$order->id}"
    );

    $response->assertStatus(409);

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'status' => 'processing',
    ]);
});

/**
 * TEST 16 : Pagination des commandes.
 */
test('orders are paginated', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    // Créer 15 commandes pour différents clients.
    foreach (range(1, 15) as $number) {
        $customer = User::factory()->create();

        Order::create([
            'user_id' => $customer->id,
            'total' => 100 + $number,
            'status' => 'pending',
        ]);
    }

    Sanctum::actingAs($admin);

    $this->getJson('/api/orders?per_page=5&page=2')
        ->assertOk()
        ->assertJsonCount(5, 'data')
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('per_page', 5)
        ->assertJsonPath('total', 15);
});


/**
 * TEST 17 : Filtrer les commandes par statut.
 */
test('orders can be filtered by status', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    Order::create([
        'user_id' => $customer->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    Order::create([
        'user_id' => $customer->id,
        'total' => 200,
        'status' => 'completed',
    ]);

    Sanctum::actingAs($admin);

    $this->getJson('/api/orders?status=pending')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.status', 'pending');
});


/**
 * TEST 18 : Un administrateur peut filtrer par utilisateur.
 */
test('an admin can filter orders by user id', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $customer1 = User::factory()->create();
    $customer2 = User::factory()->create();

    $order = Order::create([
        'user_id' => $customer1->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    Order::create([
        'user_id' => $customer2->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($admin);

    $this->getJson("/api/orders?user_id={$customer1->id}")
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $order->id);
});


/**
 * TEST 19 : Un client ne peut pas filtrer par user_id.
 */
test('a customer cannot use the user id filter', function () {

    $customer = User::factory()->create();

    $otherUser = User::factory()->create();

    Order::create([
        'user_id' => $customer->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    Order::create([
        'user_id' => $otherUser->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($customer);

    $this->getJson("/api/orders?user_id={$otherUser->id}")
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['user_id']);
});


/**
 * TEST 20 : Filtrer les commandes par période.
 */
test('orders can be filtered by date range', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $oldOrder = Order::create([
        'user_id' => $customer->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    $recentOrder = Order::create([
        'user_id' => $customer->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    // Affecter des dates distinctes.
    $oldDate = now()->subDays(10);

    $oldOrder->forceFill([
        'created_at' => $oldDate,
        'updated_at' => $oldDate,
    ])->save();

    $recentDate = now()->subDays(2);

    $recentOrder->forceFill([
        'created_at' => $recentDate,
        'updated_at' => $recentDate,
    ])->save();

    Sanctum::actingAs($admin);

    $dateFrom = now()->subDays(5)->toDateString();
    $dateTo = now()->toDateString();

    $this->getJson(
        "/api/orders?date_from={$dateFrom}&date_to={$dateTo}"
    )
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $recentOrder->id);
});


/**
 * TEST 21 : Refuser une période de dates invalide.
 */
test('invalid order date range is rejected', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    Sanctum::actingAs($admin);

    $dateFrom = '2026-12-20';
    $dateTo = '2026-12-10';

    $this->getJson(
        "/api/orders?date_from={$dateFrom}&date_to={$dateTo}"
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['date_to']);
});


/**
 * TEST 22 : Trier les commandes par total croissant.
 */
test('orders can be sorted by total ascending', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $expensiveOrder = Order::create([
        'user_id' => $customer->id,
        'total' => 300,
        'status' => 'pending',
    ]);

    $cheapOrder = Order::create([
        'user_id' => $customer->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($admin);

    $this->getJson('/api/orders?sort_by=total&sort_order=asc')
        ->assertOk()
        ->assertJsonPath('data.0.id', $cheapOrder->id)
        ->assertJsonPath('data.1.id', $expensiveOrder->id);
});
