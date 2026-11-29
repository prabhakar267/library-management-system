<?php

namespace Tests\Feature;

use App\Exceptions\BusinessRuleException;
use App\Exceptions\DomainNotFoundException;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DomainExceptionRenderingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->group(function () {
            Route::get('/_test/not-found', fn () => throw new DomainNotFoundException('Invalid Book ID'));
            Route::get('/_test/business-rule', fn () => throw new BusinessRuleException('Book not available for issue'));
        });
    }

    public static function exceptions(): array
    {
        return [
            'registro inexistente' => ['/_test/not-found', 404, 'Invalid Book ID'],
            'regra de negócio' => ['/_test/business-rule', 422, 'Book not available for issue'],
        ];
    }

    #[DataProvider('exceptions')]
    public function test_ajax_gets_status_with_only_the_message(string $uri, int $status, string $message): void
    {
        // Mesmo com APP_DEBUG forçado no phpunit.xml, o corpo não traz trace.
        $this->ajax()->get($uri)
            ->assertStatus($status)
            ->assertExactJson(['message' => $message]);
    }

    #[DataProvider('exceptions')]
    public function test_ajax_gets_the_message_without_debug(string $uri, int $status, string $message): void
    {
        config(['app.debug' => false]);

        $this->ajax()->get($uri)
            ->assertStatus($status)
            ->assertExactJson(['message' => $message]);
    }

    #[DataProvider('exceptions')]
    public function test_page_request_keeps_the_status_and_is_not_json(string $uri, int $status, string $message): void
    {
        $response = $this->get($uri)->assertStatus($status);

        $this->assertStringNotContainsString('application/json', (string) $response->headers->get('Content-Type'));
        $this->assertNull(json_decode($response->getContent(), true));
        $this->assertStringNotContainsString('{"message":"'.$message.'"}', $response->getContent());
    }
}
