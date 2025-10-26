<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TrolleyManifest;

class TrolleyManifestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TrolleyManifest::create([
            'flight_number' => 'AA789',
            'required_items' => [
                'can_coke' => 10,
                'bottle_water' => 5,
                'whiskey_bottle_half' => 1, // El Smart Execution Challenge
                'orange_juice_carton' => 2,
            ],
            'packed_items' => [],
            'status' => 'pending',
        ]);

        // Puedes agregar otro para simular opciones
        TrolleyManifest::create([
            'flight_number' => 'DL101',
            'required_items' => [
                'can_coke' => 8,
                'bottle_water' => 4,
                'red_wine_bottle_full' => 2,
            ],
            'packed_items' => [],
            'status' => 'pending',
        ]);
    }
}
