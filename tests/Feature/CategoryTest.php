<?php

use App\Models\Category;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

/*
|--------------------------------------------------------------------------
| Category Feature Tests
|--------------------------------------------------------------------------
*/

beforeEach(function () {

    // Créer un administrateur
    $admin = User::factory()->create();

    $admin->role = 'admin';
    $admin->save();

    app()->instance('category.test.admin', $admin);

    // Créer une catégorie de référence
    app()->instance('category.test.category', Category::factory()->create());
});


/**
 * TEST 1 : Un utilisateur authentifié peut consulter les catégories.
 */
test('an authenticated user can view categories', function () {

    Sanctum::actingAs(app('category.test.admin'));

    $response = $this->getJson('/api/categories');

    $response->assertOk();
});


/**
 * TEST 2 : Un utilisateur peut consulter une catégorie précise.
 */
test('an authenticated user can view a category', function () {

    Sanctum::actingAs(app('category.test.admin'));

    $response = $this->getJson(
        "/api/categories/" . app('category.test.category')->id
    );

    $response
        ->assertOk()
        ->assertJsonPath('id', app('category.test.category')->id);
});


/**
 * TEST 3 : Un administrateur peut créer une catégorie.
 */
test('an admin can create a category', function () {

    Sanctum::actingAs(app('category.test.admin'));

    $response = $this->postJson('/api/categories', [
        'name' => 'Luxury Watches',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.name', 'Luxury Watches');

    $this->assertDatabaseHas('categories', [
        'name' => 'Luxury Watches',
    ]);
});


/**
 * TEST 4 : Une catégorie avec un nom déjà utilisé est refusée.
 */
test('a category cannot be created with an existing name', function () {

    Sanctum::actingAs(app('category.test.admin'));

    $response = $this->postJson('/api/categories', [
        'name' => app('category.test.category')->name,
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name']);
});


/**
 * TEST 5 : Un client ne peut pas créer une catégorie.
 */
test('a customer cannot create a category', function () {

    $customer = User::factory()->create();

    Sanctum::actingAs($customer);

    $response = $this->postJson('/api/categories', [
        'name' => 'Unauthorized Category',
    ]);

    $response->assertForbidden();

    $this->assertDatabaseMissing('categories', [
        'name' => 'Unauthorized Category',
    ]);
});


/**
 * TEST 6 : Un administrateur peut modifier une catégorie.
 */
test('an admin can update a category', function () {

    Sanctum::actingAs(app('category.test.admin'));

    $response = $this->patchJson(
        "/api/categories/" . app('category.test.category')->id,
        [
            'name' => 'Updated Category',
        ]
    );

    $response
        ->assertOk()
        ->assertJsonPath('data.name', 'Updated Category');

    $this->assertDatabaseHas('categories', [
        'id' => app('category.test.category')->id,
        'name' => 'Updated Category',
    ]);
});


/**
 * TEST 7 : Une catégorie peut conserver son propre nom.
 */
test('a category can keep its current name when updated', function () {

    Sanctum::actingAs(app('category.test.admin'));

    $response = $this->patchJson(
        "/api/categories/" . app('category.test.category')->id,
        [
            'name' => app('category.test.category')->name,
        ]
    );

    $response->assertOk();
});


/**
 * TEST 8 : On ne peut pas modifier une catégorie
 * avec le nom d'une autre catégorie existante.
 */
test('a category cannot be updated with another existing name', function () {

    Sanctum::actingAs(app('category.test.admin'));

    $otherCategory = Category::factory()->create([
        'name' => 'Existing Category',
    ]);

    $response = $this->patchJson(
        "/api/categories/" . app('category.test.category')->id,
        [
            'name' => $otherCategory->name,
        ]
    );

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name']);
});


/**
 * TEST 9 : Un client ne peut pas modifier une catégorie.
 */
test('a customer cannot update a category', function () {

    // Créer une catégorie directement dans ce test
    $category = Category::factory()->create();

    // Créer un client
    $customer = User::factory()->create();

    Sanctum::actingAs($customer);

    $response = $this->patchJson(
        "/api/categories/{$category->id}",
        [
            'name' => 'Unauthorized Update',
        ]
    );

    $response->assertForbidden();

    $this->assertDatabaseHas('categories', [
        'id' => $category->id,
    ]);

    $this->assertDatabaseMissing('categories', [
        'name' => 'Unauthorized Update',
    ]);
});


/**
 * TEST 10 : Un administrateur peut supprimer une catégorie.
 */
test('an admin can delete a category', function () {

    Sanctum::actingAs(app('category.test.admin'));

    $response = $this->deleteJson(
        "/api/categories/" . app('category.test.category')->id
    );

    $response->assertOk();

    $this->assertDatabaseMissing('categories', [
        'id' => app('category.test.category')->id,
    ]);
});


/**
 * TEST 11 : Un client ne peut pas supprimer une catégorie.
 */
test('a customer cannot delete a category', function () {

    $customer = User::factory()->create();

    Sanctum::actingAs($customer);

    $response = $this->deleteJson(
        "/api/categories/" . app('category.test.category')->id
    );

    $response->assertForbidden();

    $this->assertDatabaseHas('categories', [
        'id' => app('category.test.category')->id,
    ]);
});


/**
 * TEST 12 : Un visiteur ne peut pas consulter les catégories.
 */
test('a guest cannot access categories', function () {

    $response = $this->getJson('/api/categories');

    $response->assertUnauthorized();
});

/**
 * TEST 13 : Pagination des catégories.
 */
test('categories are paginated', function () {

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $existingCount = Category::count();

    Category::factory()->count(15)->create();

    $response = $this->getJson(
        '/api/categories?per_page=5&page=2'
    );

    $response
        ->assertOk()
        ->assertJsonCount(5, 'data')
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('per_page', 5)
        ->assertJsonPath('total', $existingCount + 15);
});


/**
 * TEST 14 : Recherche par nom.
 */
test('categories can be searched by name', function () {

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Category::factory()->create([
        'name' => 'Gold Jewelry',
    ]);

    Category::factory()->create([
        'name' => 'Silver Watches',
    ]);

    $this->getJson('/api/categories?search=Gold')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Gold Jewelry');
});


/**
 * TEST 15 : Tri par nom.
 */
test('categories can be sorted by name ascending', function () {

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    Category::factory()->create(['name' => 'Zebra Collection']);
    Category::factory()->create(['name' => 'Luxury Collection']);
    Category::factory()->create(['name' => 'Diamond Collection']);

    $this->getJson('/api/categories?sort_by=name&sort_order=asc')
        ->assertOk()
        ->assertJsonPath('data.0.name', 'Diamond Collection')
        ->assertJsonPath('data.1.name', 'Luxury Collection')
        ->assertJsonPath('data.2.name', 'Zebra Collection');
});


/**
 * TEST 16 : Refuser les filtres invalides.
 */
test('invalid category filters are rejected', function () {

    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $this->getJson(
        '/api/categories?per_page=200&sort_by=password&sort_order=wrong'
    )
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'per_page',
            'sort_by',
            'sort_order',
        ]);
});
