<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Avis;

class aviscontroller extends Controller
{

   
    public function ajouter_avis(Request $request){
        $request->validate([
            "service_id"=>"required|exists:services,id",
            "note"=>"required|integer|min:1|max:5",
            "commentaire"=>"nullable|string",
        ]);

        Avis::create([
            "user_id"=>auth()->id(),
            "service_id"=>$request->service_id,
            "note"=>$request->note,
            "commentaire"=>$request->commentaire,
        ]);

        return response()->json(['success' => 'Avis ajouté']);
    }

    public function modfier_avis(Request $request , $id){
        $avis = Avis::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();
            
        $request->validate([
            "note"=>"required|integer|min:1|max:5",
            "commentaire"=>"nullable|string",
        ]);

        $avis->update([
            "note"=>$request->note,
            "commentaire"=>$request->commentaire,
        ]);

        return response()->json(['success' => 'Avis modifié']);
    }

    public function supprimer_avis($id){
        $avis = Avis::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $avis->delete();

        return response()->json(['success' => 'Avis supprimé']);
    }
}
