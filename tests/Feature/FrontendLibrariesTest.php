<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FrontendLibrariesTest extends TestCase
{
    use RefreshDatabase;

    public static function pages(): array
    {
        return [
            'layout do painel' => ['/', true],
            'layout das contas' => ['/sign-in', false],
        ];
    }

    #[DataProvider('pages')]
    public function test_page_loads_the_current_front_libraries(string $uri, bool $signedIn): void
    {
        if ($signedIn) {
            $this->actingAsLibrarian();
        }

        $this->get($uri)
            ->assertOk()
            ->assertSee('static/scripts/jquery-3.8.0.min.js', false)
            ->assertSee('static/scripts/underscore-1.13.8.min.js', false)
            ->assertDontSee('jquery-1.9.1', false)
            ->assertDontSee('jquery-ui', false)
            ->assertDontSee('underscore-min.js', false);
    }

    public function test_library_files_exist(): void
    {
        $this->assertFileExists(public_path('static/scripts/jquery-3.8.0.min.js'));
        $this->assertFileExists(public_path('static/scripts/underscore-1.13.8.min.js'));
    }
}
