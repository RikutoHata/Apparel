<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApparelImage extends Model
{
    protected $table='apparel_images';
    protected $fillable = [
        'product_id',
        'image_path',
    ];

    public function product()
    {
        return $this->belongsTo(ApparelProduct::class, 'product_id');
    }
    use HasFactory;
}
