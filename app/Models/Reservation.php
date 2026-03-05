<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\voiture;
use App\Models\services;
use App\Models\facture;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reservation extends Model
{
    use HasFactory;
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

    public function service()
    {
        return $this->belongsTo(Service::class); 
    }

    public function facture()
    {
        return $this->hasOne(Facture::class);
    }
}
