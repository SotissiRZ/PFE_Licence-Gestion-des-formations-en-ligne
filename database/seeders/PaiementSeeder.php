<?php

namespace Database\Seeders;

use App\Models\Paiement;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PaiementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Paiement::factory()->count(50)->create(); // Crée 50 paiements factices
    }
}
