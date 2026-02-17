<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ApparelProduct extends Model
{
    use HasFactory;
    protected $table = 'apparel_product';
    protected $fillable = [
        'name',
        'price',
        'size',
        'color',
        'description',

    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ApparelImage::class, 'product_id');
    }

    public function scopeFilter($query, Request $request)
    {
        if ($request->filled('sizes')) {
            $query->whereIn('size', $request->sizes);
        }

        if ($request->filled('colors')) {
            $query->whereIn('color', $request->colors);
        }

        if ($request->filled('price_range')) {
            [$min, $max] = explode('-', $request->price_range);
            $query->whereBetween('price', [$min, $max]);
        }

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $colorMap = [
                'あか' => 'red',
                'ピンク' => 'pink',
                'オレンジ' => 'orange',
                'きいろ' => 'yellow',
                'きみどり' => 'yellow-green',
                'みどり' => 'green',
                '水色' => 'light-blue',
                'あお' => 'blue',
                'むらさき' => 'purple',
                '茶色' => 'brown',
                'くろ' => 'black',
                'しろ' => 'white',
            ];

            if (array_key_exists($keyword, $colorMap)) {
                $keyword = $colorMap[$keyword];
            }



            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('color', 'like', "%{$keyword}%")
                    ->orWhere('size', 'like', "%{$keyword}%");
            });
        }
        return $query;
    }
}
