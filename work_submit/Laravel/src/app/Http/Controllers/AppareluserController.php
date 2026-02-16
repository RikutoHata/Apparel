<?php

namespace App\Http\Controllers;

use App\Models\ApparelProduct;
use Illuminate\Http\Request;

class AppareluserController extends Controller
{
    public function user(Request $request)
    {
        $query=ApparelProduct::query();
        if($request->filled('sizes')) {
            $query->whereIn('size', $request->sizes);
        }

        if($request->filled('colors')) {
            $query->whereIn('color', $request->colors);
        }

         if($request->filled('price_range')) {
            [$min, $max] = explode('-', $request->price_range);
            $query->whereBetween('price', [$min, $max]);
        }


        $products = $query->get();
        return view('apparel_top', compact('products'));
    }
}
