<?php

use App\Http\Controllers\facturecontroller;
use App\Http\Controllers\reservationcontroller;
use App\Http\Controllers\serviceController;
use App\Http\Controllers\voiturecontroller;
use App\Http\Controllers\aviscontroller;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {

    Route::get('/service', [serviceController::class, 'service'])->name('service');
    Route::post('/ajouterservice', [serviceController::class, 'ajouterservice'])->name('ajouterservice');
    Route::put('/modifierservice/{id}', [serviceController::class, 'modifierservice'])->name('modifierservice');
    Route::delete('/supprimerservice/{id}', [serviceController::class, 'supprimerservice'])->name('supprimerservice');

    Route::post('/ajouter_reservation', [reservationcontroller::class, 'ajouter_reservation'])->name('ajouter_reservation');
    Route::put('/modifier_reservation/{id}', [reservationcontroller::class, 'modifier_reservation'])->name('modifier_reservation');
    Route::delete('/annulee_reservation/{id}', [reservationcontroller::class, 'annulee_reservation'])->name('annulee_reservation');

    Route::post('/ajoutervoiture', [voiturecontroller::class, 'ajoutervoiture'])->name('ajoutervoiture');
    Route::put('/modifiervoiture/{id}', [voiturecontroller::class, 'modifiervoiture'])->name('modifiervoiture');

    Route::post('/creerFacture/{reservation_id}', [facturecontroller::class, 'creerFacture'])->name('creerFacture');
    Route::get('/factures', [facturecontroller::class, 'index'])->name('factures');
    Route::put('/payer/{id}', [facturecontroller::class,'payer'])->name('payer');

    Route::post('/ajouter_avis', [aviscontroller::class, 'ajouter_avis'])->name('ajouter_avis');
    Route::put('/modfier_avis/{id}', [aviscontroller::class, 'modfier_avis'])->name('modfier_avis');
    Route::delete('/supprimer_avis/{id}', [aviscontroller::class, 'supprimer_avis'])->name('supprimer_avis');


});
