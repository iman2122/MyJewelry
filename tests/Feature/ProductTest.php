<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

/*
|--------------------------------------------------------------------------
| Product Feature Tests
|--------------------------------------------------------------------------
*/

/**
 * TEST 1 : Un utilisateur authentifié peut consulter les produits.
 */
test('an authenticated user can view the products list', function () {

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $category = Category::factory()->create();

    Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $response = $this->getJson('/api/products');

    $response->assertOk();
});


/**
 * TEST 2 : Un administrateur peut créer un produit.
 */
test('an admin can create a product', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    Sanctum::actingAs($admin);

    $category = Category::factory()->create();

    $response = $this->postJson('/api/products', [
        'name' => 'Gold Necklace',
        'description' => 'Beautiful gold necklace',
        'price' => 250,
        'category_id' => $category->id,
        'stock' => 10,
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.name', 'Gold Necklace');

    $this->assertDatabaseHas('products', [
        'name' => 'Gold Necklace',
        'price' => 250,
        'stock' => 10,
        'category_id' => $category->id,
    ]);
});


/**
 * TEST 3 : Refuser la création avec des données invalides.
 */
test('product creation fails with invalid data', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    Sanctum::actingAs($admin);

    $response = $this->postJson('/api/products', []);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'name',
            'price',
            'category_id',
        ]);
});


/**
 * TEST 4 : Un client ne peut pas créer un produit.
 */
test('a customer cannot create a product', function () {

    $customer = User::factory()->create();

    Sanctum::actingAs($customer);

    $category = Category::factory()->create();

    $response = $this->postJson('/api/products', [
        'name' => 'Unauthorized Product',
        'description' => 'Test',
        'price' => 100,
        'category_id' => $category->id,
        'stock' => 5,
    ]);

    $response->assertForbidden();

    $this->assertDatabaseMissing('products', [
        'name' => 'Unauthorized Product',
    ]);
});


/**
 * TEST 5 : Un administrateur peut modifier un produit.
 */
test('an admin can update a product', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    Sanctum::actingAs($admin);

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
        'price' => 100,
    ]);

    $response = $this->patchJson(
        "/api/products/{$product->id}",
        [
            'price' => 350,
        ]
    );

    $response->assertOk();

    expect((float) $product->fresh()->price)->toBe(350.0);
});


/**
 * TEST 6 : Un client ne peut pas modifier un produit.
 */
test('a customer cannot update a product', function () {

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $customer = User::factory()->create();

    Sanctum::actingAs($customer);

    $response = $this->patchJson(
        "/api/products/{$product->id}",
        [
            'price' => 1,
        ]
    );

    $response->assertForbidden();

    // Vérifier que le prix n'a pas été modifié.
    expect((float) $product->fresh()->price)
        ->not->toBe(1.0);
});


/**
 * TEST 7 : Un administrateur peut supprimer un produit.
 */
test('an admin can delete a product', function () {

    $admin = User::factory()->create();
    $admin->role = 'admin';
    $admin->save();

    Sanctum::actingAs($admin);

    $category = Category::factory()->create();

    $product = Product::factory()->create([
        'category_id' => $category->id,
    ]);

    $response = $this->deleteJson(
        "/api/products/{$product->id}"
    );

    $response->assertOk();

    $this->assertDatabaseMissing('products', [
        'id' => $product->id,
    ]);
});


/**
 * TEST 8 : Un visiteur ne peut pas consulter les produits.
 */
test('a guest cannot access the products list', function () {

    $response = $this->getJson('/api/products');

    $response->assertUnauthorized();
});

/**
 * TEST 9 : Pagination des produits.
 */
test('products are paginated', function () {

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $category = Category::factory()->create();

    Product::factory()->count(15)->create([
        'category_id' => $category->id,
    ]);

    $response = $this->getJson('/api/products?per_page=5&page=2');

    $response
        ->assertOk()
        ->assertJsonCount(5, 'data')
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('per_page', 5)
        ->assertJsonPath('total', 15);
});


/**
 * TEST 10 : Recherche par nom ou description.
 */
test('products can be searched by name or description', function () {

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $category = Category::factory()->create();

    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Gold Necklace',
        'description' => 'Elegant jewelry',
    ]);

    Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Silver Bracelet',
        'description' => 'Beautiful design',
    ]);

    $response = $this->getJson('/api/products?search=Gold');

    $response
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Gold Necklace');
});


/**
 * TEST 11 : Filtrer les produits par catégorie.
 */
test('products can be filtered by category', function () {

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $category1 = Category::factory()->create();
    $category2 = Category::factory()->create();

    Product::factory()->create([
        'category_id' => $category1->id,
    ]);

    Product::factory()->create([
        'category_id' => $category2->id,
    ]);

    $response = $this->getJson(
        "/api/products?category_id={$category1->id}"
    );

    $response
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath(
            'data.0.category_id',
            $category1->id
        );
});


/**
 * TEST 12 : Filtrer les produits par intervalle de prix.
 */
test('products can be filtered by price range', function () {

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $category = Category::factory()->create();

    Product::factory()->create([
        'category_id' => $category->id,
        'price' => 50,
    ]);

    Product::factory()->create([
        'category_id' => $category->id,
        'price' => 100,
    ]);

    Product::factory()->create([
        'category_id' => $category->id,
        'price' => 200,
    ]);

    $response = $this->getJson(
        '/api/products?min_price=100&max_price=200'
    );

    $response
        ->assertOk()
        ->assertJsonCount(2, 'data');
});


/**
 * TEST 13 : Trier les produits par prix croissant.
 */
test('products can be sorted by price ascending', function () {

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $category = Category::factory()->create();

    $expensive = Product::factory()->create([
        'category_id' => $category->id,
        'price' => 300,
    ]);

    $cheap = Product::factory()->create([
        'category_id' => $category->id,
        'price' => 100,
    ]);

    $medium = Product::factory()->create([
        'category_id' => $category->id,
        'price' => 200,
    ]);

    $response = $this->getJson(
        '/api/products?sort_by=price&sort_order=asc'
    );

    $response
        ->assertOk()
        ->assertJsonPath('data.0.id', $cheap->id)
        ->assertJsonPath('data.1.id', $medium->id)
        ->assertJsonPath('data.2.id', $expensive->id);
});


/**
 * TEST 14 : Refuser les paramètres de pagination et de tri invalides.
 */
test('invalid product filters are rejected', function () {

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $response = $this->getJson(
        '/api/products?per_page=200&sort_by=password&sort_order=wrong'
    );

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'per_page',
            'sort_by',
            'sort_order',
        ]);
});
