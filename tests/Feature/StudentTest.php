<?php

namespace Tests\Feature;

use App\Models\Books;
use App\Models\Branch;
use App\Models\Issue;
use App\Models\Logs;
use App\Models\Student;
use App\Models\StudentCategories;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Caracterização do StudentController: cadastro público, aprovação e
 * consultas do painel.
 */
class StudentTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_only_students_waiting_for_approval(): void
    {
        $this->actingAsLibrarian();
        $pending = Student::factory()->pending()->create();
        Student::factory()->create();
        Student::factory()->rejected()->create();

        $this->ajax()->get('/student')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.student_id', $pending->student_id)
            ->assertJsonMissingPath('0.email_id');
    }

    public function test_create_lists_only_approved_students(): void
    {
        // GET /student/create é uma listagem, não um formulário.
        $this->actingAsLibrarian();
        $approved = Student::factory()->create();
        Student::factory()->pending()->create();
        Student::factory()->rejected()->create();

        $this->ajax()->get('/student/create')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.student_id', $approved->student_id)
            ->assertJsonPath('0.email_id', $approved->email_id)
            ->assertJsonPath('0.books_issued', 0);
    }

    public function test_listing_filters_by_branch(): void
    {
        $this->actingAsLibrarian();
        $branch = Branch::factory()->create();
        $inBranch = Student::factory()->create(['branch' => $branch->id]);
        Student::factory()->create();

        $this->ajax()->get('/student/create?branch='.$branch->id)
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.student_id', $inBranch->student_id);
    }

    public function test_show_pending_student(): void
    {
        $this->actingAsLibrarian();
        $student = Student::factory()->pending()->create([
            'year' => 2025,
            'branch' => Branch::factory()->create(['branch' => 'SI'])->id,
            'category' => StudentCategories::factory()->create(['category' => 'Graduacao'])->cat_id,
        ]);

        $this->ajax()->get("/student/{$student->student_id}")
            ->assertOk()
            ->assertJsonPath('approved', false)
            ->assertJsonPath('year', 25)
            ->assertJsonPath('branch', 'SI')
            ->assertJsonPath('category', 'Graduacao')
            ->assertJsonMissingPath('rejected')
            ->assertJsonMissingPath('books_issued');
    }

    public function test_show_rejected_student(): void
    {
        $this->actingAsLibrarian();
        $student = Student::factory()->rejected()->create();

        $this->ajax()->get("/student/{$student->student_id}")
            ->assertOk()
            ->assertJsonPath('rejected', true)
            ->assertJsonMissingPath('approved');
    }

    public function test_show_approved_student_with_issued_books(): void
    {
        $this->actingAsLibrarian();
        $student = Student::factory()->create(['books_issued' => 1]);
        $book = Books::factory()->create(['title' => 'Dom Casmurro']);
        Logs::factory()->create([
            'book_issue_id' => Issue::factory()->unavailable()->create(['book_id' => $book->book_id])->issue_id,
            'student_id' => $student->student_id,
            'issued_at' => (string) strtotime('2026-11-20 12:00:00 UTC'),
        ]);

        $this->ajax()->get("/student/{$student->student_id}")
            ->assertOk()
            ->assertJsonPath('books_issued', 1)
            ->assertJsonMissingPath('approved')
            ->assertJsonPath('issued_books.0.name', 'Dom Casmurro')
            ->assertJsonPath('issued_books.0.issued_at', '20-Nov');
    }

    public function test_show_unknown_student_returns_500_with_message(): void
    {
        $this->actingAsLibrarian();

        $this->ajax()->get('/student/999')
            ->assertServerError()
            ->assertJsonPath('message', 'Invalid Student ID');
    }

    public function test_update_with_flag_1_approves(): void
    {
        $this->actingAsLibrarian();
        $student = Student::factory()->pending()->create();

        $this->ajax()->put("/student/{$student->student_id}", ['flag' => '1'])
            ->assertOk()
            ->assertSeeText("Student's approval/rejection status successfully changed.");

        $this->assertDatabaseHas('students', ['student_id' => $student->student_id, 'approved' => 1, 'rejected' => 0]);
    }

    public function test_update_with_flag_0_rejects(): void
    {
        $this->actingAsLibrarian();
        $student = Student::factory()->pending()->create();

        $this->ajax()->put("/student/{$student->student_id}", ['flag' => '0'])->assertOk();

        $this->assertDatabaseHas('students', ['student_id' => $student->student_id, 'approved' => 0, 'rejected' => 1]);
    }

    public function test_public_registration_creates_pending_student(): void
    {
        $branch = Branch::factory()->create();
        $category = StudentCategories::factory()->create();

        $this->post('/student-registration', [
            'first' => 'Ana',
            'last' => 'Souza',
            'rollnumber' => '1001',
            'branch' => $branch->id,
            'year' => '2024',
            'email' => 'ana@example.com',
            'category' => $category->cat_id,
        ])->assertRedirect('/student-registration')
            ->assertSessionHas('global', 'Your request has been raised, you will be soon approved!');

        $this->assertDatabaseHas('students', [
            'first_name' => 'Ana',
            'email_id' => 'ana@example.com',
            'approved' => 0,
            'rejected' => 0,
        ]);
    }

    public function test_public_registration_rejects_names_with_spaces(): void
    {
        $this->post('/student-registration', [
            'first' => 'Ana Maria',
            'last' => 'Souza',
            'rollnumber' => '1001',
            'branch' => '1',
            'year' => '2024',
            'email' => 'ana@example.com',
            'category' => '1',
        ])->assertRedirect('/student-registration')
            ->assertSessionHasErrors('first');

        $this->assertDatabaseCount('students', 0);
    }
}
