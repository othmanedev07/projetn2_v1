<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class reservationcontroller extends Controller
{
    public function ajouter_reservation(Request $request)
    {
        Reservation::create([
            'date_reservation' => $request->date_reservation,
            'heure_reservation' => $request->heure_reservation,
            'matricule' => $request->matricule,
            'statut_reservation' => $request->statut_reservation,
            'service_id' => $request->service_id,
            'user_id' => auth()->id(),
        ]);

        $jour = date('w', strtotime($request->date_reservation));
        if ($jour == 0) {
            return back()->with('error', 'Le service est fermé le dimanche');
        }

        $heure = $request->heure_reservation;
        if ($heure < "09:00" || $heure > "20:00") {
            return back()->with('error', 'Les réservations sont disponibles seulement entre 09:00 et 20:00');
        }
    }

    public function modifier_reservation(Request $request, $id)
    {
        // Cherche uniquement la réservation de l'utilisateur connecté
        $reservation = Reservation::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $date = date('w', strtotime($request->date_reservation));
        if ($date == 0) {
            return response()->json(['error' => 'Le service est fermé le dimanche'], 400);
        }

        $heure = $request->heure_reservation;
        if ($heure < "09:00" || $heure > "20:00") {
            return response()->json(['error' => 'Les réservations sont disponibles entre 09:00 et 20:00'], 400);
        }

        // Mise à jour sécurisée
        $reservation->update([
            'date_reservation' => $request->date_reservation,
            'heure_reservation' => $request->heure_reservation,
            'matricule' => $request->matricule,
            'statut_reservation' => $request->statut_reservation,
            'service_id' => $request->service_id,
        ]);

        return response()->json(['success' => 'Réservation modifiée']);
    }

    public function annulee_reservation($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->update([
            'statut_reservation' => 'annulée'
        ]);

    }


}

