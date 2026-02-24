<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
    ];

    public function user() {
        return $this->belongsTo(ApparelUser::class , 'user_id');
    }

    public function product() {
        return $this->belongsTo(ApparelProduct::class , 'product_id');
    }
    use HasFactory;
}
