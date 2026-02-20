<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ApparelProduct;
use App\Models\ApparelCategory;

class CategoryController extends Controller
{
    public function category($categoryId)
    {
        $isCategory = true;
        $products =ApparelProduct::where('category_id', $categoryId)->get();
        $category =ApparelCategory::findOrFail($categoryId);
        return view('apparel_category', compact('category', 'products', 'isCategory'));
    }
}
