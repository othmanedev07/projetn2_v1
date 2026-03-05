<?php

namespace Database\Factories;

use App\Models\Avis;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Service;

class avisFactory extends Factory
{
    protected $model = Avis::class;

    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'service_id' =>Service::inRandomOrder()->first()->id,
            'note' => $this->faker->numberBetween(1, 5),
            'commentaire' => $this->faker->sentence(),  
        ];
    }
}
