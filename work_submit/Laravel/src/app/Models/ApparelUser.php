<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Notifications\Notifiable;

class ApparelUser extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, SoftDeletes, MustVerifyEmailTrait, Notifiable;
    protected $table = 'apparel_users';
    protected $fillable = [
        'email',
        'password',
        'role',
        'email_verified_at'
    ];

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoriteProducts()
    {
        return $this->belongsToMany(
            ApparelProduct::class,
            'favorites',
            'user_id',
            'product_id'
        );
    }

}

