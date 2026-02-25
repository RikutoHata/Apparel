<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ApparelUser;
use App\Models\ApparelProduct;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function add(ApparelProduct $product)
    {
        Favorite::firstOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
        ]);

        return response()->json(['status' => 'added']);
    }

    public function destroy(ApparelProduct $product)
    {
        Favorite::where([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
        ])->delete();

        return response()->json(['status' => 'removed']);
    }
}
