<?php
namespace Database\Factories;

use App\Models\User;
use App\Models\FormationInteractive;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Paiement>
 */
class PaiementFactory extends Factory
{
    public function definition()
    {
        return [
            'provider' => $this->faker->randomElement(['stripe', 'paypal']),
            'paddle_id' => $this->faker->unique()->numerify('##########'),
            'invoice_number' => $this->faker->optional()->numerify('FacTS-######'),
            'status' => $this->faker->randomElement(['Complété', 'En attente', 'Echoué']),
            'prix' => $this->faker->randomFloat(2, 10, 100),
            'currency' => 'EUR',
            'billed_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'user_id' => User::where('type', 'user')->inRandomOrder()->value('id') ?? User::factory(),
            'formation_id' => FormationInteractive::inRandomOrder()->value('id') ?? FormationInteractive::factory(),
            'type' => $this->faker->randomElement(['formation', 'premium']),
        ];
    }
}