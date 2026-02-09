<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;

class ApparelUser extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, SoftDeletes, MustVerifyEmailTrait;
    protected $table = 'apparel_users';
    protected $fillable = [
        'email',
        'password',
        'role',
        'email_verified_at'
    ];

}

