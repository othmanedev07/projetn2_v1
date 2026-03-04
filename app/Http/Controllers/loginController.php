<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Reservation;

class loginController extends Controller
{


   public function login(LoginRequest $request)
   {
      $credentials = $request->only('email', 'password');
      if (Auth::attempt($credentials)) {
         $request->session()->regenerate();

      }

      return back()->withErrors([
         ['email' => 'Email ou mot de passe invalide']
      ])->onlyInput('email');
   }

   public function inscription(RegisterRequest $request)
   {
      User::create([
         "nom" => $request->nom,
         'prenom' => $request->prenom,
         'email' => $request->email,
         'password' => Hash::make($request->password),
         "telephone" => $request->telephone,
         'role' => 'client'
      ]);
   }

   public function deconnexion(Request $request)
   {
      Auth::logout();
      $request->session()->invalidate();
      $request->session()->regenerateToken();
   }
   

}
