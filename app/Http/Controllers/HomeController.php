<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Categories;
use App\Models\StudentCategories;

class HomeController extends BaseController
{
    public $categories_list = [];

    public $branch_list = [];

    public $student_categories_list = [];

    public function __construct()
    {
        $this->categories_list = Categories::select()->orderBy('category')->get();
        $this->branch_list = Branch::select()->orderBy('id')->get();
        $this->student_categories_list = StudentCategories::select()->orderBy('cat_id')->get();
    }

    public function home()
    {
        return view('panel.index', [
            'categories_list' => $this->categories_list,
            'branch_list' => $this->branch_list,
            'student_categories_list' => $this->student_categories_list,
        ]);
    }
}
