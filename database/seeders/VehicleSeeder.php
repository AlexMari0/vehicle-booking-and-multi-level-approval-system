<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vehicle;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        Vehicle::create([
            'plate_number' => 'B 1234 ABC',
            'type' => 'passenger',
            'ownership' => 'owned',
            'brand' => 'Toyota',
            'model' => 'Innova',
            'year' => 2022,
            'location_id' => 1,
            'status' => 'available',
        ]);

        Vehicle::create([
            'plate_number' => 'B 5678 DEF',
            'type' => 'cargo',
            'ownership' => 'rented',
            'brand' => 'Mitsubishi',
            'model' => 'Triton',
            'year' => 2021,
            'location_id' => 3,
            'status' => 'available',
        ]);
        
        Vehicle::create([
            'plate_number' => 'DD 9999 XYZ',
            'type' => 'passenger',
            'ownership' => 'owned',
            'brand' => 'Honda',
            'model' => 'CR-V',
            'year' => 2023,
            'location_id' => 2,
            'status' => 'available',
        ]);
    }
}
