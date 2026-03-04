<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->string('num_facture')->unique();
            $table->string('date_facture');
            $table->enum('statut', ['Payée', 'Non payée'])->default('Non payée');
            $table->string('montant_total');
            $table->enum('methode_paiement', ['cash', 'carte', 'mobile_money']);
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('reservations_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};
