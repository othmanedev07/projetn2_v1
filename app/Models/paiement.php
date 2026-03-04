<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $fillable = [
        'montant',
        'methode_paiement',
        'date_paiement',
        'statut',
        'facture_id',
    ];

    public function facture()
    {
        return $this->belongsTo(Facture::class);
    }

 

}
