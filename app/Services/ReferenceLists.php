<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Categories;
use App\Models\StudentCategories;
use Illuminate\Database\Eloquent\Collection;

class ReferenceLists
{
    public function bookCategories(): Collection
    {
        return Categories::orderBy('category')->get();
    }

    public function branches(): Collection
    {
        return Branch::orderBy('id')->get();
    }

    public function studentCategories(): Collection
    {
        return StudentCategories::orderBy('cat_id')->get();
    }
}
