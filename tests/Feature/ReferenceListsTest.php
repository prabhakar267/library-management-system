<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Categories;
use App\Models\StudentCategories;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ReferenceListsTest extends TestCase
{
    use RefreshDatabase;

    public static function pagesWithBookCategories(): array
    {
        return [
            'painel inicial' => ['/', true],
            'cadastro de livros' => ['/add-books', true],
            'listagem de livros' => ['/all-books', true],
            'busca pública de livros' => ['/book', false],
        ];
    }

    public static function pagesWithStudentLists(): array
    {
        return [
            'painel inicial' => ['/', true],
            'estudantes cadastrados' => ['/registered-students', true],
            'aprovação de estudantes' => ['/students-for-approval', true],
            'cadastro público de estudante' => ['/student-registration', false],
        ];
    }

    #[DataProvider('pagesWithBookCategories')]
    public function test_page_receives_book_categories_sorted_by_name(string $uri, bool $signedIn): void
    {
        Categories::factory()->create(['category' => 'Romance']);
        Categories::factory()->create(['category' => 'Computacao']);
        if ($signedIn) {
            $this->actingAsLibrarian();
        }

        $this->get($uri)
            ->assertOk()
            ->assertViewHas('categories_list', fn ($list) => $list->pluck('category')->all() === ['Computacao', 'Romance']);
    }

    #[DataProvider('pagesWithStudentLists')]
    public function test_page_receives_branches_and_student_categories_sorted_by_id(string $uri, bool $signedIn): void
    {
        $firstBranch = Branch::factory()->create(['branch' => 'SI']);
        $secondBranch = Branch::factory()->create(['branch' => 'ADS']);
        $firstCategory = StudentCategories::factory()->create(['category' => 'Pos']);
        $secondCategory = StudentCategories::factory()->create(['category' => 'Graduacao']);
        if ($signedIn) {
            $this->actingAsLibrarian();
        }

        $this->get($uri)
            ->assertOk()
            ->assertViewHas('branch_list', fn ($list) => $list->pluck('id')->all() === [$firstBranch->id, $secondBranch->id])
            ->assertViewHas('student_categories_list', fn ($list) => $list->pluck('cat_id')->all() === [$firstCategory->cat_id, $secondCategory->cat_id]);
    }

    public function test_composer_keeps_a_list_passed_by_the_controller(): void
    {
        Categories::factory()->create(['category' => 'Computacao']);
        $fromController = collect([['id' => 99, 'category' => 'Do controller']]);

        $html = view('public.book-search', ['categories_list' => $fromController])->render();

        $this->assertStringContainsString('Do controller', $html);
        $this->assertStringNotContainsString('Computacao', $html);
    }
}
