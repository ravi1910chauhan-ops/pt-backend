<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

class DefaultController extends Controller
{
    public function index()
    {
        return view('default.index');
    }
}
