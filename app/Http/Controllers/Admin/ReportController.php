<?php

namespace App\Http\Controllers\Admin;

use App\Exports\BookingsExport;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\Location;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = Vehicle::orderBy('brand')->get();
        $locations = Location::orderBy('name')->get();

        // Default to current calendar month if start_date or end_date are empty
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        if (empty($startDate)) {
            $startDate = now()->startOfMonth()->format('Y-m-d');
            $request->merge(['start_date' => $startDate]);
        }

        if (empty($endDate)) {
            $endDate = now()->endOfMonth()->format('Y-m-d');
            $request->merge(['end_date' => $endDate]);
        }

        $query = Booking::with(['requester.location', 'vehicle', 'driver.user', 'approvals.approver']);

        // Filter: Start Date
        if ($startDate) {
            $query->where('start_datetime', '>=', $startDate . ' 00:00:00');
        }

        // Filter: End Date
        if ($endDate) {
            $query->where('end_datetime', '<=', $endDate . ' 23:59:59');
        }

        // Filter: Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter: Vehicle
        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        // Filter: Location (Requester's Location)
        if ($request->filled('location_id')) {
            $query->whereHas('requester', function ($q) use ($request) {
                $q->where('location_id', $request->location_id);
            });
        }

        // Compute summary metrics on the filtered query builder (before pagination)
        $totalBookings = $query->count();
        $totalApproved = (clone $query)->whereIn('status', ['approved', 'completed'])->count();
        
        $totalMileage = 0;
        $allFilteredBookings = (clone $query)->get();
        foreach ($allFilteredBookings as $b) {
            $totalMileage += self::getDistance($b->origin, $b->destination);
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.reports.index', compact('bookings', 'vehicles', 'locations', 'totalBookings', 'totalApproved', 'totalMileage'));
    }

    private static function getDistance($origin, $destination)
    {
        $o = strtolower(trim($origin));
        $d = strtolower(trim($destination));

        if (str_contains($o, 'office') && str_contains($d, 'alpha')) return 180;
        if (str_contains($o, 'office') && str_contains($d, 'makassar')) return 1400;
        if (str_contains($o, 'alpha') && str_contains($d, 'beta')) return 45;
        if (str_contains($o, 'beta') && str_contains($d, 'gamma')) return 60;
        if (str_contains($o, 'office') && str_contains($d, 'beta')) return 220;
        
        return 120; // Default average distance
    }

    public function export(Request $request)
    {
        $filename = 'bookings-report-' . now()->format('Ymd-His') . '.xlsx';
        return Excel::download(new BookingsExport($request->all()), $filename);
    }
}
