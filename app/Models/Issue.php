<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = array('added_by', 'available_status', 'book_id');

    public $timestamps = false;

    protected $table = 'book_issue';
    protected $primaryKey = 'issue_id';

    protected $hidden = array();

}
