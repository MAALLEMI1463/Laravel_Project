<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'email',
        'password',
        'user_name',
    ];

    protected $hidden = [
        'password',
    ];

    // Relation: Un utilisateur a plusieurs voitures
    public function cars()
    {
        return $this->hasMany(Car::class, 'user_id');
    }
}