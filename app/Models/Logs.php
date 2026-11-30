<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logs extends Model
{
    use HasFactory;

    protected $fillable = ['book_issue_id', 'student_id', 'issue_by', 'issued_at', 'return_time'];

    public $timestamps = false;

    protected $table = 'book_issue_log';

    protected $primaryKey = 'id';

    protected $hidden = [];

    public function issue()
    {
        return $this->belongsTo(Issue::class, 'book_issue_id', 'issue_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }
}
