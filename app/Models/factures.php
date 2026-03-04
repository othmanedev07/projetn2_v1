<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable = [
        'num_facture',  
        'date_facture',
        'statut',
        'montant_total',
        'methode_paiement',
        'user_id',
        'reservations_id',
    ];
     public function user()
    {
        return $this->belongsTo(User::class);  
    }
    
    public function reservation()
    {
        return $this->belongsTo(Reservation::class);  
    }
    
}
