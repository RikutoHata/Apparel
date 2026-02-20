<?php

namespace App\Http\Controllers;

use App\Models\ApparelProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AppareluserController extends Controller
{
    public function index(Request $request)
    {

        $products = ApparelProduct::filter($request)->get();
        return view('apparel_top', compact('products'));
    }
}
