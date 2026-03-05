<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Reservation;
use App\Models\Voiture;
use App\Models\Service;

/**
 */
class reservationFactory extends Factory
{
    protected $model = Reservation::class;
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'service_id' => Service::inRandomOrder()->first()->id,
            'voitures_id' => Voiture::inRandomOrder()->first()->id, 
            'date_reservation' => $this->faker->date(),
            'heure_reservation' => $this->faker->time(),
            'matricule' => $this->faker->bothify('??-####-??'),
            'statut_reservation' => $this->faker->randomElement(['en_attente', 'confirmee', 'annulee', 'terminee']),
 
        ];
    }
}
