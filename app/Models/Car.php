<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_car';

    protected $fillable = [
        'user_id',
        'brand',
        'model',
        'image',
        'description',
        'price',
        'discount',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relation : une voiture peut avoir plusieurs orders
    public function orders()
    {
        return $this->hasMany(Order::class, 'Car_id', 'id_car');
    }

}