<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Client extends Authenticatable
{
    protected $table = 'clients';
    protected $primaryKey = 'id_Client';

    protected $fillable = [
        'Email',
        'Password',
        'Telephone',
        'Addresse',
        'email_verified_at',
    ];

    protected $hidden = ['Password'];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relation : un client peut avoir plusieurs orders
    public function orders()
    {
        return $this->hasMany(Order::class, 'Client_id', 'id_Client');
    }

     // Relation : un client peut avoir plusieurs vérifications email
    public function emailVerifications()
    {
        return $this->hasMany(ClientEmailVerification::class, 'client_id', 'id_Client');
    }
}
