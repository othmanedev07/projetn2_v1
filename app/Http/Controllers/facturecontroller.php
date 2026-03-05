<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Reservation;
use Illuminate\Http\Request;

class facturecontroller extends Controller
{
    // Créer une facture pour une réservation
    public function creerFacture($reservation_id)
    {
        $reservation = Reservation::findOrFail($reservation_id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $facture = Facture::create([
            'reservation_id' => $reservation->id,
            'montant' => $reservation->service->prix,
            'statut' => 'Non payée',
        ]);

        return response()->json($facture);
    }

    // Afficher les factures que pour les admin
    public function index()
    {
        $factures = Facture::with('reservation.service')
            ->whereHas('reservation', function ($query) {
                $query->where('user_id', auth()->id());
            })->get();

        return response()->json($factures);
    }

    // Modifier le statut (payer)
    public function payer($id)
    {
        $facture = Facture::findOrFail($id);

        if ($facture->reservation->user_id != auth()->id()) {
            return response()->json(['error' => 'Vous ne pouvez pas payer cette facture'], 403);
        }
        $facture->statut = 'Payée';
        $facture->save();

        return response()->json(['message' => 'Facture payée avec succès', 'facture' => $facture]);
    }
}