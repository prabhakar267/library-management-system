<?php

namespace App\Http\Controllers;

class HomeController extends BaseController
{
    public function home()
    {
        return view('panel.index');
    }
}
