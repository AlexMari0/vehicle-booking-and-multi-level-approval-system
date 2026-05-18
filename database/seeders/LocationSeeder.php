<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['name' => 'Head Office Jakarta', 'type' => 'head_office'],
            ['name' => 'Branch Office Makassar', 'type' => 'branch'],
            ['name' => 'Mine Site Alpha', 'type' => 'mine'],
            ['name' => 'Mine Site Beta', 'type' => 'mine'],
            ['name' => 'Mine Site Gamma', 'type' => 'mine'],
            ['name' => 'Mine Site Delta', 'type' => 'mine'],
            ['name' => 'Mine Site Epsilon', 'type' => 'mine'],
            ['name' => 'Mine Site Zeta', 'type' => 'mine'],
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}
