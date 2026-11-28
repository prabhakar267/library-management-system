<?php

namespace Tests\Feature;

use App\Models\Books;
use App\Models\Branch;
use App\Models\Categories;
use App\Models\Issue;
use App\Models\Logs;
use App\Models\Student;
use App\Models\StudentCategories;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Caracterização do BooksController (resource /books, público).
 *
 * Os nomes de campo com erro de digitação ('avaliable', 'avaliability')
 * fazem parte do contrato com o JavaScript e são verificados de propósito.
 */
class BooksTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_books_with_copy_counts(): void
    {
        $book = Books::factory()->create();
        Issue::factory()->count(2)->create(['book_id' => $book->book_id]);
        Issue::factory()->unavailable()->create(['book_id' => $book->book_id]);

        $this->ajax()->get('/books')
            ->assertOk()
            ->assertExactJson([[
                'book_id' => $book->book_id,
                'title' => $book->title,
                'author' => $book->author,
                'description' => $book->description,
                'category_id' => $book->category_id,
                'total_books' => 3,
                'avaliable' => 2,
            ]]);
    }

    public function test_index_filters_by_category(): void
    {
        $category = Categories::factory()->create();
        $inCategory = Books::factory()->create(['category_id' => $category->id]);
        Books::factory()->create();

        $this->ajax()->get('/books?category_id='.$category->id)
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.book_id', $inCategory->book_id);
    }

    public function test_index_ignores_empty_category_filter(): void
    {
        // No 4.2, Input::has() era falso para string vazia. O equivalente
        // hoje é filled(), não has(): com has() a lista viria vazia.
        Books::factory()->count(2)->create();

        $this->ajax()->get('/books?category_id=')
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_show_searches_title_or_author_and_reports_availability(): void
    {
        $available = Books::factory()->create(['title' => 'Refatoracao', 'author' => 'Martin Fowler']);
        Issue::factory()->create(['book_id' => $available->book_id]);

        $lent = Books::factory()->create(['title' => 'Outro livro', 'author' => 'Fowler Junior']);
        Issue::factory()->unavailable()->create(['book_id' => $lent->book_id]);

        Books::factory()->create(['title' => 'Sem relacao', 'author' => 'Ninguem']);

        $this->ajax()->get('/books/fowler')
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.title', 'Refatoracao')
            ->assertJsonPath('0.avaliability', true)
            ->assertJsonPath('1.title', 'Outro livro')
            ->assertJsonPath('1.avaliability', false);
    }

    public function test_store_creates_book_and_its_copies(): void
    {
        $user = $this->actingAsLibrarian();
        $category = Categories::factory()->create();

        $this->ajax()->post('/books', [
            'add_book_data' => json_encode([
                'title' => 'Codigo Limpo',
                'author' => 'Robert C. Martin',
                'description' => 'Habilidades praticas',
                'category' => $category->id,
                'number' => 3,
            ]),
        ])->assertOk()->assertSeeText('Books Added successfully to Database');

        $book = Books::where('title', 'Codigo Limpo')->firstOrFail();
        $this->assertSame($user->id, $book->added_by);
        $this->assertSame(3, Issue::where('book_id', $book->book_id)->where('available_status', 1)->count());
    }

    public function test_store_fails_for_visitors_only_because_of_mysql_strict_mode(): void
    {
        // A rota é pública. No legado (modo estrito desligado) um visitante
        // conseguia cadastrar livros, gravando added_by = 0. Hoje o insert
        // falha com added_by nulo: a proteção é acidental.
        $this->ajax()->post('/books', [
            'add_book_data' => json_encode([
                'title' => 'Livro', 'author' => 'Autor', 'description' => 'Desc',
                'category' => 1, 'number' => 1,
            ]),
        ])->assertServerError();

        $this->assertDatabaseCount('books', 0);
    }

    public function test_edit_shows_available_copy(): void
    {
        $category = Categories::factory()->create(['category' => 'Computacao']);
        $book = Books::factory()->create(['category_id' => $category->id]);
        $issue = Issue::factory()->create(['book_id' => $book->book_id]);

        $this->ajax()->get("/books/{$issue->issue_id}/edit")
            ->assertOk()
            ->assertJsonPath('issue_id', $issue->issue_id)
            ->assertJsonPath('book_name', $book->title)
            ->assertJsonPath('author', $book->author)
            ->assertJsonPath('category', 'Computacao')
            ->assertJsonPath('available_status', true)
            ->assertJsonMissingPath('student');
    }

    public function test_edit_shows_student_holding_a_lent_copy(): void
    {
        $student = Student::factory()->create([
            'roll_num' => '1001',
            'year' => 2024,
            'branch' => Branch::factory()->create(['branch' => 'ADS'])->id,
            'category' => StudentCategories::factory()->create(['category' => 'Graduacao'])->cat_id,
        ]);
        $log = Logs::factory()->create(['student_id' => $student->student_id]);

        $this->ajax()->get("/books/{$log->book_issue_id}/edit")
            ->assertOk()
            ->assertJsonPath('available_status', false)
            ->assertJsonPath('student.student_id', $student->student_id)
            ->assertJsonPath('student.roll_num', '1001/ADS/24')
            ->assertJsonPath('student.category', 'Graduacao')
            ->assertJsonMissingPath('student.email_id');
    }

    public function test_edit_with_unknown_copy_returns_500_with_message(): void
    {
        $this->ajax()->get('/books/999/edit')
            ->assertServerError()
            ->assertJsonPath('message', 'Invalid Book ID');
    }
}
