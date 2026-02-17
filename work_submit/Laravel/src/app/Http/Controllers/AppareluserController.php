<?php

namespace App\Http\Controllers;

use App\Models\ApparelProduct;
use Illuminate\Http\Request;

class AppareluserController extends Controller
{
    public function index(Request $request)
    {
        $products = ApparelProduct::with('images')
        ->filter($request)
        ->get();
        return view('apparel_top', compact('products'));
    }

}
