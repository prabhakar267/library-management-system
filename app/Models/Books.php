<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    use HasFactory;

    protected $fillable = ['book_id', 'title', 'author', 'category_id', 'description', 'added_by'];

    public $timestamps = false;

    protected $table = 'books';

    protected $primaryKey = 'book_id';

    protected $hidden = [];

    public function issues()
    {
        return $this::count();
    }
}
