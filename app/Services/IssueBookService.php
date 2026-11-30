<?php

namespace App\Services;

use App\Models\Issue;
use App\Models\Logs;
use App\Models\Student;
use App\Models\StudentCategories;
use App\Exceptions\DomainNotFoundException;
use App\Exceptions\BusinessRuleException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IssueBookService
{
    public function issue(int $issueId, int $studentId): void
    {
        DB::transaction(function () use ($issueId, $studentId) {
            // Guard: aluno existe e está aprovado
            $student = Student::lockForUpdate()->find($studentId);
            if (! $student) {
                throw new DomainNotFoundException('Invalid Student ID');
            }
            if ($student->approved !== 1) {
                throw new BusinessRuleException('Student still not approved by Admin Librarian');
            }

            // Guard: limite da categoria não excedido
            $category = StudentCategories::where('cat_id', '=', $student->category)->firstOrFail();
            if ($student->books_issued >= $category->max_allowed) {
                throw new BusinessRuleException('Student cannot issue any more books');
            }

            // Guard: exemplar existe e está disponível
            $copy = Issue::lockForUpdate()->find($issueId);
            if (! $copy) {
                throw new DomainNotFoundException('Invalid Book Issue ID');
            }
            if ($copy->available_status !== 1) {
                throw new BusinessRuleException('Book not available for issue');
            }

            // Emprestar: criar log, mudar disponibilidade e incrementar contador
            $log = new Logs;

            $log->book_issue_id = $issueId;
            $log->student_id = $studentId;
            $log->issue_by = Auth::id();
            $log->issued_at = time();
            $log->return_time = 0;
            $log->save();

            // mudando a disponibilidade do exemplar
            $copy = Issue::find($issueId);
            $copy->available_status = 0;
            $copy->save();

            // aumentando número de livros emitidos pelo estudante
            $student = Student::find($studentId);
            $student->books_issued = $student->books_issued + 1;
            $student->save();
        });
    }
}
