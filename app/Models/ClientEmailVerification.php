<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class ClientEmailVerification extends Model
{
    protected $table = 'client_email_verifications';

    // Pas de updated_at car la table n'a que created_at
    public $timestamps = false;

    protected $fillable = [
        'client_id',
        'code',
        'expired_at',
        'created_at',
    ];

    protected $casts = [
        'expired_at'  => 'datetime',
        'created_at'  => 'datetime',
    ];

    // Relation : appartient à un client
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id', 'id_Client');
    }

    // Vérifier si le code est expiré
    public function isExpired(): bool
    {
        return Carbon::now()->greaterThan($this->expired_at);
    }
}