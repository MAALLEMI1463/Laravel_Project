<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $table = 'factures';
    protected $primaryKey = 'id_Facture';

    protected $fillable = [
        'Order_id',
        'Total_Amount',
    ];

    // Relation : une facture appartient à un order
    public function order()
    {
        return $this->belongsTo(Order::class, 'Order_id', 'id_Order');
    }
}
