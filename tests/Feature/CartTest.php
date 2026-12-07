
<?php

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

/*
|--------------------------------------------------------------------------
| Cart Feature Tests
|--------------------------------------------------------------------------
*/

/**
 * TEST 1 : Un utilisateur peut consulter son panier.
 * Le panier est créé automatiquement s'il n'existe pas.
 */
test('an authenticated user can view their cart', function () {

    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->getJson('/api/carts');

    $response
        ->assertOk()
        ->assertJsonStructure([
            'id',
            'user_id',
            'items',
        ]);

    $this->assertDatabaseHas('carts', [
        'user_id' => $user->id,
    ]);
});


/**
 * TEST 2 : Un visiteur ne peut pas consulter un panier.
 */
test('a guest cannot access the cart', function () {

    $response = $this->getJson('/api/carts');

    $response->assertUnauthorized();
});


/**
 * TEST 3 : Un utilisateur ne peut pas consulter
 * le panier d'un autre utilisateur.
 */
test('a user cannot view another users cart', function () {

    $owner = User::factory()->create();

    $otherUser = User::factory()->create();

    $otherCart = Cart::create([
        'user_id' => $otherUser->id,
    ]);

    Sanctum::actingAs($owner);

    $response = $this->getJson(
        "/api/carts/{$otherCart->id}"
    );

    $response->assertNotFound();
});


/**
 * TEST 4 : Un utilisateur peut ajouter un produit
 * dans son panier.
 */
test('a user can add a product to their cart', function () {

    $user = User::factory()->create();

    $cart = Cart::create([
        'user_id' => $user->id,
    ]);

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'stock' => 10,
    ]);

    Sanctum::actingAs($user);

    $response = $this->postJson(
        "/api/carts/{$cart->id}/items",
        [
            'product_id' => $product->id,
            'quantity' => 2,
        ]
    );

    $response
        ->assertCreated()
        ->assertJsonPath('item.quantity', 2);

    $this->assertDatabaseHas('cart_items', [
        'cart_id' => $cart->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    // Ajouter au panier ne diminue pas encore le stock.
    expect($product->fresh()->stock)->toBe(10);
});


/**
 * TEST 5 : Refuser une quantité supérieure au stock.
 */
test('a user cannot add more products than available stock', function () {

    $user = User::factory()->create();

    $cart = Cart::create([
        'user_id' => $user->id,
    ]);

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'stock' => 3,
    ]);

    Sanctum::actingAs($user);

    $response = $this->postJson(
        "/api/carts/{$cart->id}/items",
        [
            'product_id' => $product->id,
            'quantity' => 5,
        ]
    );

    $response->assertUnprocessable();

    $this->assertDatabaseMissing('cart_items', [
        'cart_id' => $cart->id,
        'product_id' => $product->id,
    ]);

    expect($product->fresh()->stock)->toBe(3);
});


/**
 * TEST 6 : Ajouter le même produit augmente sa quantité.
 */
test('adding an existing product increases its cart quantity', function () {

    $user = User::factory()->create();

    $cart = Cart::create([
        'user_id' => $user->id,
    ]);

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'stock' => 10,
    ]);

    $item = CartItem::create([
        'cart_id' => $cart->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    Sanctum::actingAs($user);

    $response = $this->postJson(
        "/api/carts/{$cart->id}/items",
        [
            'product_id' => $product->id,
            'quantity' => 3,
        ]
    );

    $response
        ->assertCreated()
        ->assertJsonPath('item.quantity', 5);

    $this->assertDatabaseHas('cart_items', [
        'id' => $item->id,
        'quantity' => 5,
    ]);
});


/**
 * TEST 7 : Un utilisateur peut modifier la quantité
 * d'un produit dans son panier.
 */
test('a user can update a cart item quantity', function () {

    $user = User::factory()->create();

    $cart = Cart::create([
        'user_id' => $user->id,
    ]);

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'stock' => 10,
    ]);

    $item = CartItem::create([
        'cart_id' => $cart->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    Sanctum::actingAs($user);

    $response = $this->putJson(
        "/api/carts/{$cart->id}/items/{$item->id}",
        [
            'quantity' => 5,
        ]
    );

    $response
        ->assertOk()
        ->assertJsonPath('item.quantity', 5);

    $this->assertDatabaseHas('cart_items', [
        'id' => $item->id,
        'quantity' => 5,
    ]);
});


/**
 * TEST 8 : Refuser une quantité supérieure au stock
 * lors de la modification.
 */
test('a user cannot update quantity beyond available stock', function () {

    $user = User::factory()->create();

    $cart = Cart::create([
        'user_id' => $user->id,
    ]);

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'stock' => 3,
    ]);

    $item = CartItem::create([
        'cart_id' => $cart->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    Sanctum::actingAs($user);

    $response = $this->putJson(
        "/api/carts/{$cart->id}/items/{$item->id}",
        [
            'quantity' => 5,
        ]
    );

    $response->assertUnprocessable();

    expect($item->fresh()->quantity)->toBe(2);
});


/**
 * TEST 9 : Un utilisateur peut supprimer
 * un article de son panier.
 */
test('a user can remove an item from their cart', function () {

    $user = User::factory()->create();

    $cart = Cart::create([
        'user_id' => $user->id,
    ]);

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $item = CartItem::create([
        'cart_id' => $cart->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    Sanctum::actingAs($user);

    $response = $this->deleteJson(
        "/api/carts/{$cart->id}/items/{$item->id}"
    );

    $response->assertOk();

    $this->assertDatabaseMissing('cart_items', [
        'id' => $item->id,
    ]);
});


/**
 * TEST 10 : Un utilisateur ne peut pas modifier
 * un article appartenant au panier d'un autre.
 */
test('a user cannot update another users cart item', function () {

    $owner = User::factory()->create();

    $otherUser = User::factory()->create();

    $otherCart = Cart::create([
        'user_id' => $otherUser->id,
    ]);

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'stock' => 10,
    ]);

    $item = CartItem::create([
        'cart_id' => $otherCart->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    Sanctum::actingAs($owner);

    $response = $this->putJson(
        "/api/carts/{$otherCart->id}/items/{$item->id}",
        [
            'quantity' => 5,
        ]
    );

    $response->assertForbidden();

    expect($item->fresh()->quantity)->toBe(2);
});


/**
 * TEST 11 : Un utilisateur ne peut pas supprimer
 * un article du panier d'un autre.
 */
test('a user cannot remove another users cart item', function () {

    $owner = User::factory()->create();

    $otherUser = User::factory()->create();

    $otherCart = Cart::create([
        'user_id' => $otherUser->id,
    ]);

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $item = CartItem::create([
        'cart_id' => $otherCart->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    Sanctum::actingAs($owner);

    $response = $this->deleteJson(
        "/api/carts/{$otherCart->id}/items/{$item->id}"
    );

    $response->assertNotFound();

    $this->assertDatabaseHas('cart_items', [
        'id' => $item->id,
    ]);
});

