<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppareluserController extends Controller
{
    public function user()
    {
        return view('apparel_top');
    }
}
