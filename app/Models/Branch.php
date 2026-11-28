<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = array('id', 'branch');

    public $timestamps = false;

    protected $table = 'branches';
    protected $primaryKey = 'id';

    protected $hidden = array();

}
