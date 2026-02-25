<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApparelProductVariant extends Model
{
    public function product()
    {
        return $this->belongsTo(ApparelProduct::class);
    }
    use HasFactory;
}
