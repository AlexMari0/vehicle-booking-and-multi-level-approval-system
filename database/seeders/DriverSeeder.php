<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Driver;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        Driver::create([
            'user_id' => 4, // John Doe
            'license_number' => 'SIM-B1-12345',
            'license_expiry' => '2028-12-31',
            'status' => 'available',
        ]);

        Driver::create([
            'user_id' => 5, // Jane Smith
            'license_number' => 'SIM-A-67890',
            'license_expiry' => '2027-05-15',
            'status' => 'available',
        ]);
    }
}
