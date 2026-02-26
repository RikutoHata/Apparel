<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ApparelProduct;

class ApparelProductController extends Controller
{

    public function index(Request $request)
    {
        $query = ApparelProduct::with(['variants'])->filter($request);
        if (auth()->check()) {
            $query->with(['favorites' => function ($q) {
                $q->where('user_id', auth()->id());
            }]);
        }
        $products = $query->get();

        $favoriteProducts = auth()->check()
            ? auth()->user()->favoriteProducts()->get()
            : collect();

        return view('apparel_top', compact('products', 'favoriteProducts'));
    }


    public function detail($id)
    {
        $product = ApparelProduct::with('variants')->findOrFail($id);
        $isFavorite = false;

        if (auth()->check()) {
            $isFavorite = $product->favorites()
                ->where('user_id', auth()->id())
                ->exists();
        }
        return view('apparel_detail', compact('product', 'isFavorite'));
    }

    public function topback(Request $request)
    {
        return redirect()->route('apparel.index');
    }
}
