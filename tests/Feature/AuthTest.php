
<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| Authentication Feature Tests
|--------------------------------------------------------------------------
*/

/**
 * TEST 1 : Inscription réussie.
 */
test('a user can register successfully', function () {

    $response = $this->postJson('/api/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response
        ->assertCreated()
        ->assertJsonStructure([
            'message',
            'user' => [
                'id',
                'name',
                'email',
            ],
            'token',
        ]);

    $this->assertDatabaseHas('users', [
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);

    $user = User::where('email', 'test@example.com')->firstOrFail();

    expect(Hash::check('Password123!', $user->password))->toBeTrue();
});


/**
 * TEST 2 : Refuser une inscription avec un email existant.
 */
test('a user cannot register with an existing email', function () {

    User::factory()->create([
        'email' => 'existing@example.com',
    ]);

    $response = $this->postJson('/api/register', [
        'name' => 'Another User',
        'email' => 'existing@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});


/**
 * TEST 3 : Connexion avec des identifiants corrects.
 */
test('a user can login with valid credentials', function () {

    $user = User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'Password123!',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'login@example.com',
        'password' => 'Password123!',
    ]);

    $response
        ->assertOk()
        ->assertJsonStructure([
            'message',
            'user' => [
                'id',
                'name',
                'email',
            ],
            'token',
        ]);

    $this->assertDatabaseHas('personal_access_tokens', [
        'tokenable_id' => $user->id,
        'tokenable_type' => User::class,
    ]);
});


/**
 * TEST 4 : Refuser une connexion avec un mauvais mot de passe.
 */
test('a user cannot login with an incorrect password', function () {

    User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'Password123!',
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'login@example.com',
        'password' => 'WrongPassword!',
    ]);

    $response
        ->assertUnauthorized()
        ->assertJson([
            'message' => 'Email ou mot de passe incorrect',
        ]);
});


/**
 * TEST 5 : Refuser l'accès à une route protégée sans token.
 */
test('an unauthenticated user cannot access protected routes', function () {

    $response = $this->getJson('/api/user');

    $response
        ->assertUnauthorized()
        ->assertJson([
            'success' => false,
            'message' => 'Authentification requise. Veuillez vous connecter.',
            'errors' => [],
        ]);
});


/**
 * TEST 6 : Déconnexion et révocation du token.
 */

test('a user can logout and revoke the current token', function () {

    $user = User::factory()->create();

    // Créer un véritable token Sanctum
    $issuedToken = $user->createToken('test-token');

    $tokenId = $issuedToken->accessToken->id;

    // Déconnexion avec le token
    $response = $this
        ->withToken($issuedToken->plainTextToken)
        ->postJson('/api/logout');

    $response
        ->assertOk()
        ->assertJson([
            'message' => 'Déconnexion réussie',
        ]);

    // Vérifier que le token a été supprimé de la base
    $this->assertDatabaseMissing('personal_access_tokens', [
        'id' => $tokenId,
    ]);

    // Réinitialiser les Guards pour la requête suivante
    $this->app['auth']->forgetGuards();

    // Vérifier que l'ancien token ne fonctionne plus
    $this->getJson('/api/user')
        ->assertUnauthorized();
});
