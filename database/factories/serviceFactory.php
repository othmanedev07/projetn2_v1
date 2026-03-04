<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Service;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'nom' => $this->faker->randomElement([
                'Lavage extérieur',
                'Lavage intérieur',
                'Lavage complet',
                'Polissage',
                'Nettoyage moteur'
            ]),
            'description' => $this->faker->sentence(),
            'prix' => $this->faker->numberBetween(50, 300),
            'statut' => 'disponible',
        ];
    }
}