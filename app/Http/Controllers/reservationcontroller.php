<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class reservationcontroller extends Controller
{
    public function ajouter_reservation(Request $request){
        Reservation::create([
            'date_reservation'=>$request->date_reservation,
            'heure_reservation'=>$request->heure_reservation,
            'matricule'=>$request->matricule,
            'statut_reservation'=>$request->statut_reservation,
            'service_id'=>$request->service_id,
            'user_id'=>auth()->id(),
        ]);
    }

    public function modifier_reservation(Request $request , $id){
        $reservation=Reservation::findOrFail($id);
        $reservation->update([
            'date_reservation'=>$request->date_reservation,
            'heure_reservation'=>$request->heure_reservation,
            'matricule'=>$request->matricule,
            'statut_reservation'=>$request->statut_reservation,
            'service_id'=>$request->service_id,
            'user_id'=>auth()->id(),
        ]);

    }

    public function annulee_reservation($id){
        $reservation = Reservation::findOrFail($id);
        $reservation->update([
        'statut_reservation' => 'annulée'
    ]);
    }
    
}

