<?php

namespace Tests\Feature;

use App\Models\Books;
use App\Models\Issue;
use App\Models\Logs;
use App\Models\Student;
use App\Models\StudentCategories;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Caracterização do LogController: empréstimo, devolução e listagem dos
 * empréstimos em andamento (resource /issue-log).
 */
class LoanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsLibrarian();
    }

    private function issue(int $issueId, int $studentId)
    {
        return $this->ajax()->post('/issue-log', [
            'data' => ['bookID' => $issueId, 'studentID' => $studentId],
        ]);
    }

    public function test_issues_available_copy_to_approved_student(): void
    {
        $student = Student::factory()->create();
        $copy = Issue::factory()->create();

        $this->issue($copy->issue_id, $student->student_id)
            ->assertOk()
            ->assertSeeText('Successfully Issued');

        $this->assertDatabaseHas('book_issue_log', [
            'book_issue_id' => $copy->issue_id,
            'student_id' => $student->student_id,
            'return_time' => '0',
        ]);
        $this->assertSame(0, $copy->fresh()->available_status);
        $this->assertSame(1, $student->fresh()->books_issued);
    }

    public function test_does_not_issue_to_unknown_student(): void
    {
        $copy = Issue::factory()->create();

        $this->issue($copy->issue_id, 999)
            ->assertNotFound()
            ->assertJsonPath('message', 'Invalid Student ID');
    }

    public function test_does_not_issue_to_student_not_approved(): void
    {
        $copy = Issue::factory()->create();

        foreach ([Student::factory()->pending()->create(), Student::factory()->rejected()->create()] as $student) {
            $this->issue($copy->issue_id, $student->student_id)
                ->assertUnprocessable()
                ->assertJsonPath('message', 'Student still not approved by Admin Librarian');
        }

        $this->assertDatabaseCount('book_issue_log', 0);
    }

    public function test_does_not_issue_beyond_category_limit(): void
    {
        $category = StudentCategories::factory()->create(['max_allowed' => 2]);
        $student = Student::factory()->create(['category' => $category->cat_id, 'books_issued' => 2]);
        $copy = Issue::factory()->create();

        $this->issue($copy->issue_id, $student->student_id)
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Student cannot issue any more books');
    }

    public function test_does_not_issue_unknown_copy(): void
    {
        $student = Student::factory()->create();

        $this->issue(999, $student->student_id)
            ->assertNotFound()
            ->assertJsonPath('message', 'Invalid Book Issue ID');
    }

    public function test_does_not_issue_copy_already_lent(): void
    {
        $student = Student::factory()->create();
        $copy = Issue::factory()->unavailable()->create();

        $this->issue($copy->issue_id, $student->student_id)
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Book not available for issue');
    }

    public function test_returns_lent_copy(): void
    {
        // A devolução é feita por POST (/issue-log/{id}/return), com o id do
        // exemplar, não do empréstimo.
        $student = Student::factory()->create(['books_issued' => 1]);
        $log = Logs::factory()->create(['student_id' => $student->student_id]);

        $this->ajax()->post("/issue-log/{$log->book_issue_id}/return")
            ->assertOk()
            ->assertSeeText('Successfully returned');

        $this->assertNotSame('0', $log->fresh()->return_time);
        $this->assertSame(1, Issue::find($log->book_issue_id)->available_status);
        $this->assertSame(0, $student->fresh()->books_issued);
    }

    public function test_does_not_return_copy_that_is_not_lent(): void
    {
        $copy = Issue::factory()->create();

        $this->ajax()->post("/issue-log/{$copy->issue_id}/return")
            ->assertNotFound()
            ->assertJsonPath('message', 'Invalid Book ID entered or book already returned');
    }

    public function test_get_edit_no_longer_returns_copy(): void
    {
        $student = Student::factory()->create(['books_issued' => 1]);
        $log = Logs::factory()->create(['student_id' => $student->student_id]);

        $this->ajax()->get("/issue-log/{$log->book_issue_id}/edit")
            ->assertNotFound();

        $this->assertSame('0', $log->fresh()->return_time);
    }

    public function test_index_lists_open_loans_with_return_date_14_days_later(): void
    {
        // Regressão do bug do "15-Jan": no legado, a data de devolução era
        // calculada sobre a data já formatada como texto.
        $student = Student::factory()->create(['first_name' => 'Ana', 'last_name' => 'Souza']);
        $book = Books::factory()->create(['title' => 'Dom Casmurro']);
        $copy = Issue::factory()->unavailable()->create(['book_id' => $book->book_id]);
        Logs::factory()->create([
            'book_issue_id' => $copy->issue_id,
            'student_id' => $student->student_id,
            'issued_at' => (string) strtotime('2026-11-20 12:00:00 UTC'),
        ]);
        Logs::factory()->create(['return_time' => (string) time()]);

        $this->ajax()->get('/issue-log')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.book_name', 'Dom Casmurro')
            ->assertJsonPath('0.student_name', 'Ana Souza')
            ->assertJsonPath('0.issued_at', '20-Nov')
            ->assertJsonPath('0.return_at', '04-Dec');
    }
}
