<?php

namespace App\Http\Controllers;

use App\Models\ApparelProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AppareluserController extends Controller
{
    public function index(Request $request)
    {
        $query = ApparelProduct::filter($request);
        if(auth()->check()) {
            $query->with(['favorites' => function($q) {
                $q->where('user_id', auth()->id());
            }]);
        }
        $products = ApparelProduct::filter($request)->get();
        $favoriteProducts = auth()->check()
        ?auth()->user()->favoriteProducts
        :collect();
        return view('apparel_top', compact('products', 'favoriteProducts'));
    }
}
