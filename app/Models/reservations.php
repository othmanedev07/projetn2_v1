<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\voiture;
use App\Models\services;
use App\Models\facture;

class Reservation extends Model
{
    protected $fillable = [
        'date_reservation',
        'heure_reservation',
        'matricule',
        'statut_reservation',
        'service_id',
        'user_id',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

  
    public function services()
    {
        return $this->belongsTo(Service::class);
    }

    public function facture()
    {
        return $this->hasOne(Facture::class);
    }
}
