<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class serviceController extends Controller
{
    public function service(){
        $services=Service::where('statut','Disponible')->get();
        return view('service',compact('services'));

    }


    public function ajouterservice(Request $request){
        Service::create([
            'nom'=>$request->nom,
            'description'=>$request->description,
            'prix'=>$request->prix,
            'statut'=>$request->statut,
        ]);
    }
    public function modifierservice(Request $request , $id){
            $service=Service::findOrFail($id);
            $service->update([
                'nom'=>$request->nom,
                'description'=>$request->description,
                'prix'=>$request->prix,
                'statut'=>$request->statut,
            ]);

        }

    public function supprimerservice($id){
        $services=Service::findOrFail($id);
        $services->delete();
    }
    }

