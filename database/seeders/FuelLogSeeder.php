<?php

namespace Database\Seeders;

use App\Models\FuelLog;
use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Database\Seeder;

class FuelLogSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = Vehicle::all();
        $admin = User::where('role', 'admin')->first();

        if ($vehicles->isEmpty() || !$admin) {
            return;
        }

        // Seed logs for the last 30 days
        $odometer = [
            1 => 10000,
            2 => 15000,
            3 => 5000,
        ];

        for ($i = 30; $i >= 0; $i--) {
            $date = now()->subDays($i);

            // Randomly seed on some days
            foreach ($vehicles as $vehicle) {
                if (rand(1, 3) === 1) { // 1 in 3 chance per day
                    $liters = rand(20, 50);
                    $cost = $liters * 12500; // e.g. Rp 12,500 per liter
                    $odometer[$vehicle->id] += rand(100, 300);

                    FuelLog::create([
                        'vehicle_id' => $vehicle->id,
                        'liters' => $liters,
                        'cost' => $cost,
                        'odometer' => $odometer[$vehicle->id],
                        'logged_at' => $date,
                        'logged_by' => $admin->id,
                    ]);
                }
            }
        }
    }
}
