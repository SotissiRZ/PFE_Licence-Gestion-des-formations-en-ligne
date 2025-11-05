<?php

namespace Database\Factories;

use App\Models\Souscription;
use App\Models\User;
use App\Models\Paiement;
use Illuminate\Database\Eloquent\Factories\Factory;

class SouscriptionFactory extends Factory
{
    protected $model = Souscription::class;

    public function definition()
    {
        return [
            'trial_starts_at' => $this->faker->optional()->dateTimeBetween('-1 month', 'now'),
            'trial_ends_at' => $this->faker->optional()->dateTimeBetween('now', '+1 month'),
            'transaction_id' => Paiement::inRandomOrder()->first()->id,
            'user_id' => User::inRandomOrder()->first()->id,
            'created_at' => $this->faker->optional()->dateTimeBetween('-1 year', 'now'),
            'updated_at' => now(),
        ];
    }
}