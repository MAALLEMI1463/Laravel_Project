<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id_Order';

    protected $fillable = [
        'Client_id',
        'Car_id',
        'Stripe_session_id',
        'Order_Date',
        'Status',
        'Total_Amount',
    ];

    // Relation : un order appartient à un client
    public function client()
    {
        return $this->belongsTo(Client::class, 'Client_id', 'id_Client');
    }

    // Relation : un order appartient à une voiture
    public function car()
    {
        return $this->belongsTo(Car::class, 'Car_id', 'id_car');
    }

    // Relation : un order a une facture
    public function facture()
    {
        return $this->hasOne(Facture::class, 'Order_id', 'id_Order');
    }
}
