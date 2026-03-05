<?php

namespace Database\Factories;
use App\Models\User;
use App\Models\Voiture;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\voiture>
 */
class voitureFactory extends Factory
{
    protected $model = Voiture::class;


    public function definition(): array
    {
        return [
                'matricule' => $this->faker->bothify('??-####-??'),
                'marque' => $this->faker->randomElement(['Toyota', 'Honda', 'Ford', 'Chevrolet', 'BMW']),
                'modele' => $this->faker->word(),
                'user_id' => User::inRandomOrder()->first()->id, 
        ];
    }
}
