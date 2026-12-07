
<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

/*
|--------------------------------------------------------------------------
| OrderItem Feature Tests
|--------------------------------------------------------------------------
*/

/**
 * TEST 1 : Un visiteur ne peut pas consulter les articles de commande.
 */
test('a guest cannot access order items', function () {

    $response = $this->getJson('/api/order-items');

    $response->assertUnauthorized();
});


/**
 * TEST 2 : Un client consulte uniquement les articles de ses commandes.
 */
test('a customer can only view their own order items', function () {

    $customer = User::factory()->create();
    $otherUser = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $ownOrder = Order::create([
        'user_id' => $customer->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    $otherOrder = Order::create([
        'user_id' => $otherUser->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    $ownItem = OrderItem::create([
        'order_id' => $ownOrder->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    OrderItem::create([
        'order_id' => $otherOrder->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => 100,
    ]);

    Sanctum::actingAs($customer);

    $response = $this->getJson('/api/order-items');

    $response
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $ownItem->id);
});


/**
 * TEST 3 : Un administrateur peut consulter tous les articles.
 */
test('an admin can view all order items', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $order1 = Order::create([
        'user_id' => $user1->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    $order2 = Order::create([
        'user_id' => $user2->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    OrderItem::create([
        'order_id' => $order1->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    OrderItem::create([
        'order_id' => $order2->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => 100,
    ]);

    Sanctum::actingAs($admin);

    $response = $this->getJson('/api/order-items');

    $response
        ->assertOk()
        ->assertJsonCount(2, 'data');
});


/**
 * TEST 4 : Un client peut consulter un article
 * appartenant à sa propre commande.
 */
test('a customer can view their own order item', function () {

    $customer = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 150,
        'status' => 'pending',
    ]);

    $item = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 150,
    ]);

    Sanctum::actingAs($customer);

    $response = $this->getJson(
        "/api/order-items/{$item->id}"
    );

    $response
        ->assertOk()
        ->assertJsonPath('id', $item->id);
});


/**
 * TEST 5 : Un client ne peut pas consulter
 * l'article d'une commande appartenant à un autre client.
 */
test('a customer cannot view another users order item', function () {

    $customer = User::factory()->create();
    $otherUser = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $order = Order::create([
        'user_id' => $otherUser->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    $item = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    Sanctum::actingAs($customer);

    $response = $this->getJson(
        "/api/order-items/{$item->id}"
    );

    $response->assertForbidden();
});


/**
 * TEST 6 : Un administrateur peut ajouter un article
 * et le prix est calculé depuis le produit.
 */
test('an admin can add an order item using the product price', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'price' => 125,
        'stock' => 10,
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 0,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($admin);

    $response = $this->postJson('/api/order-items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.quantity', 2);

    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => 125,
    ]);

    // Le stock diminue de 2.
    expect($product->fresh()->stock)->toBe(8);

    // Le total devient 125 x 2 = 250.
    expect((float) $order->fresh()->total)->toBe(250.0);
});


/**
 * TEST 7 : Un client ne peut pas ajouter manuellement
 * un article à une commande.
 */
test('a customer cannot create an order item', function () {

    $customer = User::factory()->create();

    Sanctum::actingAs($customer);

    $response = $this->postJson('/api/order-items', []);

    $response->assertForbidden();

    $this->assertDatabaseCount('order_items', 0);
});


/**
 * TEST 8 : Un administrateur ne peut pas imposer
 * un prix unitaire dans la requête.
 */
test('an admin cannot submit a custom unit price', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'price' => 100,
        'stock' => 10,
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 0,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($admin);

    $response = $this->postJson('/api/order-items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => 1,
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['unit_price']);

    expect($product->fresh()->stock)->toBe(10);

    $this->assertDatabaseCount('order_items', 0);
});


/**
 * TEST 9 : Un administrateur peut modifier la quantité.
 * Le stock et le total sont recalculés.
 */
test('an admin can update an order item quantity', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'price' => 50,
        'stock' => 8,
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    $item = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => 50,
    ]);

    Sanctum::actingAs($admin);

    $response = $this->putJson(
        "/api/order-items/{$item->id}",
        [
            'quantity' => 4,
        ]
    );

    $response
        ->assertOk()
        ->assertJsonPath('data.quantity', 4);

    // Deux unités supplémentaires sont retirées du stock.
    expect($product->fresh()->stock)->toBe(6);

    // Le nouveau total est 4 x 50 = 200.
    expect((float) $order->fresh()->total)->toBe(200.0);
});


/**
 * TEST 10 : Refuser une quantité supérieure au stock.
 */
test('an admin cannot increase quantity beyond available stock', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'price' => 50,
        'stock' => 1,
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 50,
        'status' => 'pending',
    ]);

    $item = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 50,
    ]);

    Sanctum::actingAs($admin);

    $response = $this->putJson(
        "/api/order-items/{$item->id}",
        [
            'quantity' => 5,
        ]
    );

    $response->assertUnprocessable();

    // Aucune modification ne doit avoir lieu.
    expect($item->fresh()->quantity)->toBe(1);
    expect($product->fresh()->stock)->toBe(1);
    expect((float) $order->fresh()->total)->toBe(50.0);
});


/**
 * TEST 11 : Un client ne peut pas modifier un article.
 */
test('a customer cannot update an order item', function () {

    $customer = User::factory()->create();
    $orderOwner = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'stock' => 10,
    ]);

    $order = Order::create([
        'user_id' => $orderOwner->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    $item = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    Sanctum::actingAs($customer);

    $response = $this->putJson(
        "/api/order-items/{$item->id}",
        [
            'quantity' => 5,
        ]
    );

    $response->assertForbidden();

    expect($item->fresh()->quantity)->toBe(1);
});


/**
 * TEST 12 : Un administrateur peut supprimer
 * un article et restaurer le stock.
 */
test('an admin can delete an order item and restore stock', function () {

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
        "/api/order-items/{$item->id}"
    );

    $response->assertOk();

    // L'article est supprimé.
    $this->assertDatabaseMissing('order_items', [
        'id' => $item->id,
    ]);

    // Les deux unités sont restaurées.
    expect($product->fresh()->stock)->toBe(5);

    // Le total de la commande est recalculé à zéro.
    expect((float) $order->fresh()->total)->toBe(0.0);
});


/**
 * TEST 13 : Un administrateur ne peut pas supprimer
 * un article d'une commande déjà traitée.
 */
test('an admin cannot delete an item from a processed order', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'stock' => 3,
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 200,
        'status' => 'processing',
    ]);

    $item = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => 100,
    ]);

    Sanctum::actingAs($admin);

    $response = $this->deleteJson(
        "/api/order-items/{$item->id}"
    );

    $response->assertStatus(409);

    // L'article et le stock restent inchangés.
    $this->assertDatabaseHas('order_items', [
        'id' => $item->id,
    ]);

    expect($product->fresh()->stock)->toBe(3);
});

/**
 * TEST 14 : Pagination des articles de commande.
 */
test('order items are paginated', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 1500,
        'status' => 'pending',
    ]);

    foreach (range(1, 15) as $number) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 100,
        ]);
    }

    Sanctum::actingAs($admin);

    $this->getJson('/api/order-items?per_page=5&page=2')
        ->assertOk()
        ->assertJsonCount(5, 'data')
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('per_page', 5)
        ->assertJsonPath('total', 15);
});


/**
 * TEST 15 : Recherche par nom du produit.
 */
test('order items can be searched by product name', function () {

    $customer = User::factory()->create();

    $category = Category::factory()->create();

    $goldProduct = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Gold Necklace',
    ]);

    $silverProduct = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Silver Bracelet',
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $goldProduct->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $silverProduct->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    Sanctum::actingAs($customer);

    $this->getJson('/api/order-items?search=Gold')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.product.name', 'Gold Necklace');
});


/**
 * TEST 16 : Filtrer les articles par produit.
 */
test('order items can be filtered by product', function () {

    $customer = User::factory()->create();

    $category = Category::factory()->create();

    $product1 = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $product2 = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 200,
        'status' => 'pending',
    ]);

    $item = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product1->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product2->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    Sanctum::actingAs($customer);

    $this->getJson("/api/order-items?product_id={$product1->id}")
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $item->id);
});


/**
 * TEST 17 : Filtrer les articles par statut de commande.
 */
test('order items can be filtered by order status', function () {

    $customer = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $pendingOrder = Order::create([
        'user_id' => $customer->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    $completedOrder = Order::create([
        'user_id' => $customer->id,
        'total' => 100,
        'status' => 'completed',
    ]);

    $pendingItem = OrderItem::create([
        'order_id' => $pendingOrder->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    OrderItem::create([
        'order_id' => $completedOrder->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    Sanctum::actingAs($customer);

    $this->getJson('/api/order-items?status=pending')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $pendingItem->id);
});


/**
 * TEST 18 : Un administrateur peut filtrer par client.
 */
test('an admin can filter order items by user id', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $customer1 = User::factory()->create();
    $customer2 = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $order1 = Order::create([
        'user_id' => $customer1->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    $order2 = Order::create([
        'user_id' => $customer2->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    $item1 = OrderItem::create([
        'order_id' => $order1->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    OrderItem::create([
        'order_id' => $order2->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    Sanctum::actingAs($admin);

    $this->getJson("/api/order-items?user_id={$customer1->id}")
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $item1->id);
});


/**
 * TEST 19 : Un client ne peut pas filtrer par user_id.
 */
test('a customer cannot filter order items by another user id', function () {

    $customer = User::factory()->create();

    $otherUser = User::factory()->create();

    Sanctum::actingAs($customer);

    $this->getJson("/api/order-items?user_id={$otherUser->id}")
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['user_id']);
});


/**
 * TEST 20 : Filtrer les articles par période de commande.
 */
test('order items can be filtered by order date range', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $oldOrder = Order::create([
        'user_id' => $customer->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    $recentOrder = Order::create([
        'user_id' => $customer->id,
        'total' => 100,
        'status' => 'pending',
    ]);

    $oldItem = OrderItem::create([
        'order_id' => $oldOrder->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    $recentItem = OrderItem::create([
        'order_id' => $recentOrder->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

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
        "/api/order-items?date_from={$dateFrom}&date_to={$dateTo}"
    )
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $recentItem->id);
});


/**
 * TEST 21 : Trier les articles par prix unitaire croissant.
 */
test('order items can be sorted by unit price ascending', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    $customer = User::factory()->create();

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $order = Order::create([
        'user_id' => $customer->id,
        'total' => 600,
        'status' => 'pending',
    ]);

    $expensiveItem = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 300,
    ]);

    $cheapItem = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 100,
    ]);

    $mediumItem = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 200,
    ]);

    Sanctum::actingAs($admin);

    $this->getJson(
        '/api/order-items?sort_by=unit_price&sort_order=asc'
    )
        ->assertOk()
        ->assertJsonPath('data.0.id', $cheapItem->id)
        ->assertJsonPath('data.1.id', $mediumItem->id)
        ->assertJsonPath('data.2.id', $expensiveItem->id);
});


/**
 * TEST 22 : Refuser les paramètres de filtrage invalides.
 */
test('invalid order item filters are rejected', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    Sanctum::actingAs($admin);

    $this->getJson(
        '/api/order-items?status=invalid&per_page=200&sort_by=password&sort_order=wrong'
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'status',
            'per_page',
            'sort_by',
            'sort_order',
        ]);
});

