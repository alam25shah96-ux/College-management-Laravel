<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'role_id',
        'photo',
        'email',
        'password_hash',
        'phone'
    ];

    protected $hidden = [
        'password_hash',
    ];

    
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    
    public function getJWTCustomClaims()
    {
        return [];
    }

    public function getAuthPassword()
{
    return $this->password_hash;
}


    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
