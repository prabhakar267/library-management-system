<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Caracterização do controle de acesso (antes, filtros auth/guest do
 * app/filters.php do Laravel 4.2).
 */
class RouteAccessTest extends TestCase
{
    use RefreshDatabase;

    public static function guestPages(): array
    {
        return [
            'login' => ['/sign-in'],
            'criação de conta' => ['/create'],
            'cadastro de estudante' => ['/student-registration'],
            'busca de livros' => ['/book'],
        ];
    }

    public static function authenticatedPages(): array
    {
        return [
            'painel inicial' => ['/'],
            'cadastro de livros' => ['/add-books'],
            'listagem de livros' => ['/all-books'],
            'estudantes cadastrados' => ['/registered-students'],
            'aprovação de estudantes' => ['/students-for-approval'],
            'empréstimo e devolução' => ['/issue-return'],
            'empréstimos em andamento' => ['/currently-issued'],
        ];
    }

    #[DataProvider('guestPages')]
    public function test_guest_page_is_shown_to_visitors(string $uri): void
    {
        $this->get($uri)->assertOk();
    }

    #[DataProvider('guestPages')]
    public function test_guest_page_redirects_signed_in_users_home(string $uri): void
    {
        $this->actingAsLibrarian();

        $this->get($uri)->assertRedirect('/');
    }

    #[DataProvider('authenticatedPages')]
    public function test_authenticated_page_redirects_visitors_to_sign_in(string $uri): void
    {
        $this->get($uri)->assertRedirect('/sign-in');
    }

    #[DataProvider('authenticatedPages')]
    public function test_authenticated_page_is_shown_to_signed_in_users(string $uri): void
    {
        $this->actingAsLibrarian();

        $this->get($uri)->assertOk();
    }

    public function test_ajax_request_without_session_gets_401(): void
    {
        $this->ajax()->get('/issue-log')->assertUnauthorized();
    }

    public function test_books_resource_is_public(): void
    {
        $this->ajax()->get('/books')->assertOk();
    }
}
