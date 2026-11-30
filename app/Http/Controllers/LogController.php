<?php

namespace App\Http\Controllers;

use App\Models\Books;
use App\Models\Issue;
use App\Models\Logs;
use App\Models\Student;
use App\Exceptions\DomainNotFoundException;
use App\Services\IssueBookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogController extends BaseController
{
    public function index()
    {
        // Eager loading: 3 queries no total (logs, exemplares, estudantes),
        // em vez de uma por linha (N+1 do legado). Os livros entram numa
        // quarta query indexada por book_id.
        $logs = Logs::with(['issue', 'student'])
            ->where('return_time', '=', 0)
            ->orderBy('issued_at', 'DESC')
            ->get();

        $books = Books::whereIn('book_id', $logs->pluck('issue.book_id')->filter()->unique())
            ->get()
            ->keyBy('book_id');

        // Datas formatadas num só lugar (o cálculo do return_at precisa
        // vir antes de issued_at virar texto: no legado, "27-Nov" + 1209600
        // dava sempre 15-Jan de 1970).
        return $logs->map(function (Logs $log) use ($books) {
            $issued_timestamp = (int) $log->issued_at;

            return [
                'id' => $log->id,
                'book_issue_id' => $log->book_issue_id,
                'student_id' => $log->student_id,
                'book_name' => $log->issue ? ($books[$log->issue->book_id]->title ?? null) : null,
                'student_name' => $log->student->first_name.' '.$log->student->last_name,
                'issued_at' => date('d-M', $issued_timestamp),
                'return_at' => date('d-M', $issued_timestamp + 1209600),
            ];
        });
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $data = $request->input('data');
        $bookID = $data['bookID'];
        $studentID = $data['studentID'];

        (new IssueBookService())->issue($bookID, $studentID);

        return 'Successfully Issued';
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        // A devolução foi movida para POST /issue-log/{id}/return
        // (ver returnCopy). Este endpoint GET não faz mais devoluções.
        throw new DomainNotFoundException('Use POST /issue-log/{id}/return para devoluções');
    }

    public function returnCopy($id)
    {
        $conditions = [
            'book_issue_id' => $id,
            'return_time' => 0,
        ];

        $log = Logs::where($conditions)
            ->firstOrFail();

        if (! $log) {
            throw new DomainNotFoundException('Invalid Book ID entered or book already returned');
        }

        $log_id = $log->id;
        $student_id = $log->student_id;
        $issue_id = $log->book_issue_id;

        DB::transaction(function () use ($log_id, $student_id, $issue_id) {
            // change log status by changing return time
            $log_change = Logs::find($log_id);
            $log_change->return_time = time();
            $log_change->save();

            // decrease student book issue counter
            $student = Student::find($student_id);
            $student->books_issued = $student->books_issued - 1;
            $student->save();

            // change issue availability status
            $issue = Issue::find($issue_id);
            $issue->available_status = 1;
            $issue->save();
        });

        return 'Successfully returned';
    }

    public function update($id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }

    public function renderLogs()
    {
        return view('panel.logs');
    }

    public function renderIssueReturn()
    {
        return view('panel.issue-return');
    }
}
