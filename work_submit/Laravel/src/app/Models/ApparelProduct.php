<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ApparelProduct extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'price',
        'size',
        'color',
        'image_path',
        'description',
        'category_id',

    ];

    public function category()
    {
        return $this->belongsTo(ApparelCategory::class);
    }

    public function variants()
    {
        return $this->hasMany(ApparelProductVariant::class);
    }


    public function scopeFilter($query, $request)
    {
        if (!$request instanceof \Illuminate\Http\Request) {
            return $query;
        }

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
                'きみどり' => 'yellowgreen',
                'みどり' => 'green',
                '水色' => 'lightblue',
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

    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'product_id');
    }

    public function isFavorited()
    {
        if (!auth()->check()) {
            return false;
        }

        return $this->favorites()->where('user_id', auth()->id())->exists();
    }
}
