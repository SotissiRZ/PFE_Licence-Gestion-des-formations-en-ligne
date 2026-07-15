<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FormationInteractiveFactory extends Factory
{
    public function definition(): array
    {
        return [
            'Domaine' => $this->faker->randomElement(['Informatique', 'Marketing', 'Design', 'Gestion']),
            'Titre' => $this->faker->sentence(3),
            'Prix' => $this->faker->randomFloat(2, 100, 1000),
            'Nb_séances' => $this->faker->numberBetween(3, 12),
            'Image' => 'default.jpg',
            'Mail_Instituteur' => $this->faker->email(),
            'programme' => 'Programme de formation démo',
            'Description' => $this->faker->paragraph(),
        ];
    }
}