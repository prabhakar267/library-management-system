<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Caracterização do AccountController: criação de conta, login e logout
 * do bibliotecário.
 */
class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_librarian_account_without_name(): void
    {
        $response = $this->post('/create', [
            'username' => 'novo_bibliotecario',
            'password' => 'segredo',
            'password_again' => 'segredo',
        ]);

        // A mensagem promete um e-mail que nunca é enviado.
        $response->assertRedirect('/sign-in')
            ->assertSessionHas('global', 'Your account has been created. We have sent you an email to activate your account');

        $user = User::where('username', 'novo_bibliotecario')->firstOrFail();
        $this->assertNull($user->name);
        $this->assertTrue(Hash::check('segredo', $user->password));
    }

    public function test_create_account_requires_matching_passwords(): void
    {
        $this->post('/create', [
            'username' => 'novo_bibliotecario',
            'password' => 'segredo',
            'password_again' => 'outra',
        ])->assertRedirect('/create')->assertSessionHasErrors('password_again');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_create_account_rejects_duplicated_username(): void
    {
        User::factory()->create(['username' => 'repetido']);

        $this->post('/create', [
            'username' => 'repetido',
            'password' => 'segredo',
            'password_again' => 'segredo',
        ])->assertRedirect('/create')->assertSessionHasErrors('username');
    }

    public function test_signs_in_with_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => Hash::make('segredo')]);

        $this->post('/sign-in', [
            'username' => $user->username,
            'password' => 'segredo',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_does_not_sign_in_with_wrong_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('segredo')]);

        $this->post('/sign-in', [
            'username' => $user->username,
            'password' => 'errada',
        ])->assertRedirect('/sign-in')
            ->assertSessionHas('global', 'Wrong Email or Wrong Password.');

        $this->assertGuest();
    }

    public function test_sign_in_requires_username_and_password(): void
    {
        $this->post('/sign-in', [])
            ->assertRedirect('/sign-in')
            ->assertSessionHasErrors(['username', 'password']);
    }

    public function test_signs_out(): void
    {
        $this->actingAsLibrarian();

        $this->get('/sign-out')->assertRedirect('/');

        $this->assertGuest();
    }
}
