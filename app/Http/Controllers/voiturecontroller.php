<?php

namespace App\Http\Controllers;

use App\Models\Voiture;
use Illuminate\Http\Request;

class voiturecontroller extends Controller
{
    public function ajoutervoiture(Request $request){
        Voiture::create([
            'marque'=>$request->marque,
            'modele'=>$request->modele,
            'matricule'=>$request->matricule,
            'user_id'=>auth()->id(),
        ]);
    }

    public function modifiervoiture(Request $request , $id){
        $voiture=Voiture::findOrFail($id);
        $voiture->update([
            'marque'=>$request->marque,
            'modele'=>$request->modele,
            'matricule'=>$request->matricule,
            'user_id'=>auth()->id(),
        ]);

    }
}
