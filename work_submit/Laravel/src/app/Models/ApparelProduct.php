<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApparelProduct extends Model
{
    use HasFactory;
    protected $table='apparel_product';
    protected $fillable = [
        'name',
        'price',
        'size',
        'color',

    ];

    public function category()
    {
        return $this ->belongsTo(Category::class);
    }
}
