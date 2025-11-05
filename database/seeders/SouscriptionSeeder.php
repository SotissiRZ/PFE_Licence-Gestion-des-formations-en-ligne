<?php

namespace Database\Seeders;

use App\Models\Souscription;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SouscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Souscription::factory()->count(100)->create();
    }
}
