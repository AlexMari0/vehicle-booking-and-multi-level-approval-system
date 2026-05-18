<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\FuelLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total bookings (this month)
        $totalBookingsThisMonth = Booking::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // 2. Pending approvals count (bookings currently in pending status)
        $pendingApprovalsCount = Booking::whereIn('status', ['pending', 'partially_approved'])->count();

        // 3. Available vehicles count
        $availableVehiclesCount = Vehicle::where('status', 'available')->count();

        return view('admin.dashboard', compact(
            'totalBookingsThisMonth',
            'pendingApprovalsCount',
            'availableVehiclesCount'
        ));
    }

    public function chartData()
    {
        // 1. Bar Chart: Bookings per day (last 30 days)
        $bookingsPerDay = Booking::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $bookingsChart = [
            'labels' => [],
            'data' => []
        ];

        // Fill in missing dates to make a smooth line/bar
        for ($i = 30; $i >= 0; $i--) {
            $dateStr = now()->subDays($i)->toDateString();
            $bookingsChart['labels'][] = now()->subDays($i)->format('d M');
            
            $found = $bookingsPerDay->firstWhere('date', $dateStr);
            $bookingsChart['data'][] = $found ? $found->count : 0;
        }

        // 2. Doughnut Chart: Vehicle type usage (bookings by vehicle type)
        $vehicleTypeUsage = Booking::join('vehicles', 'bookings.vehicle_id', '=', 'vehicles.id')
            ->select('vehicles.type', DB::raw('count(*) as count'))
            ->groupBy('vehicles.type')
            ->get();

        $vehicleChart = [
            'labels' => ['Passenger', 'Cargo'],
            'data' => [0, 0]
        ];

        foreach ($vehicleTypeUsage as $usage) {
            if ($usage->type === 'passenger') {
                $vehicleChart['data'][0] = $usage->count;
            } elseif ($usage->type === 'cargo') {
                $vehicleChart['data'][1] = $usage->count;
            }
        }

        // 3. Line Chart: Fuel consumption trend (last 30 days)
        $fuelPerDay = FuelLog::select(DB::raw('DATE(logged_at) as date'), DB::raw('SUM(liters) as total_liters'))
            ->where('logged_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $fuelChart = [
            'labels' => [],
            'data' => []
        ];

        for ($i = 30; $i >= 0; $i--) {
            $dateStr = now()->subDays($i)->toDateString();
            $fuelChart['labels'][] = now()->subDays($i)->format('d M');
            
            $found = $fuelPerDay->firstWhere('date', $dateStr);
            $fuelChart['data'][] = $found ? round(floatval($found->total_liters), 2) : 0;
        }

        return response()->json([
            'bookings' => $bookingsChart,
            'vehicles' => $vehicleChart,
            'fuel' => $fuelChart
        ]);
    }
}
