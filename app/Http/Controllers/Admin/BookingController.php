<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingApproval;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\User;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::select('bookings.*')
            ->with(['requester', 'vehicle', 'driver.user', 'approvals.approver']);

        // Filters
        if ($request->filled('status')) {
            $query->where('bookings.status', $request->status);
        }

        if ($request->filled('driver_id')) {
            $query->where('bookings.driver_id', $request->driver_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('bookings.start_datetime', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('bookings.end_datetime', '<=', $request->end_date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('bookings.booking_code', 'like', "%{$search}%")
                  ->orWhere('bookings.origin', 'like', "%{$search}%")
                  ->orWhere('bookings.destination', 'like', "%{$search}%")
                  ->orWhere('bookings.purpose', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortColumn = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        $allowedSortColumns = [
            'booking_code',
            'vehicle',
            'driver',
            'origin',
            'start_datetime',
            'status',
            'created_at'
        ];

        if (in_array($sortColumn, $allowedSortColumns)) {
            if ($sortColumn === 'vehicle') {
                $query->join('vehicles', 'bookings.vehicle_id', '=', 'vehicles.id')
                    ->orderBy('vehicles.brand', $sortDirection)
                    ->orderBy('vehicles.model', $sortDirection);
            } elseif ($sortColumn === 'driver') {
                $query->join('drivers', 'bookings.driver_id', '=', 'drivers.id')
                    ->join('users', 'drivers.user_id', '=', 'users.id')
                    ->orderBy('users.name', $sortDirection);
            } else {
                $query->orderBy("bookings.{$sortColumn}", $sortDirection);
            }
        } else {
            $query->orderBy('bookings.created_at', 'desc');
        }

        $bookings = $query->paginate(10)->withQueryString();
        $drivers = Driver::with('user')->get();

        return view('admin.bookings.index', compact('bookings', 'drivers'));
    }

    public function checkResources(Request $request)
    {
        $start = $request->get('start_datetime');
        $end = $request->get('end_datetime');

        if (!$start || !$end) {
            return response()->json([
                'vehicles' => [],
                'drivers' => []
            ]);
        }

        // Overlapping bookings: start < $end AND end > $start AND status not cancelled/rejected/completed
        $overlappingBookings = Booking::where(function($query) use ($start, $end) {
                $query->where('start_datetime', '<', $end)
                      ->where('end_datetime', '>', $start);
            })
            ->whereNotIn('status', ['cancelled', 'rejected', 'completed']);

        $occupiedVehicleIds = $overlappingBookings->pluck('vehicle_id')->toArray();
        $occupiedDriverIds = $overlappingBookings->pluck('driver_id')->toArray();

        // Get available vehicles
        $vehicles = Vehicle::where('status', 'available')
            ->whereNotIn('id', $occupiedVehicleIds)
            ->get();

        // Get available drivers
        $drivers = Driver::with('user')
            ->where('status', 'available')
            ->whereNotIn('id', $occupiedDriverIds)
            ->get();

        // Map for easier select input rendering
        $formattedVehicles = $vehicles->map(function($v) {
            return [
                'id' => $v->id,
                'text' => '[' . ucfirst($v->ownership) . '] ' . $v->brand . ' ' . $v->model . ' (' . $v->plate_number . ')'
            ];
        });

        $formattedDrivers = $drivers->map(function($d) {
            return [
                'id' => $d->id,
                'text' => $d->user->name . ' - License: ' . $d->license_number
            ];
        });

        return response()->json([
            'vehicles' => $formattedVehicles,
            'drivers' => $formattedDrivers
        ]);
    }

    public function create()
    {
        $vehicles = Vehicle::where('status', 'available')->get();
        $drivers = Driver::with('user')->where('status', 'available')->get();
        $locations = Location::all();
        
        // Approvers split by level
        $approversLevel1 = User::where('role', 'approver')->where('level', 1)->get();
        $approversLevel2 = User::where('role', 'approver')->where('level', 2)->get();

        return view('admin.bookings.create', compact('vehicles', 'drivers', 'locations', 'approversLevel1', 'approversLevel2'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'purpose' => 'required|string',
            'start_datetime' => 'required|date|after_or_equal:today',
            'end_datetime' => 'required|date|after:start_datetime',
            'approver_l1_id' => 'required|exists:users,id',
            'approver_l2_id' => 'required|exists:users,id',
        ]);

        DB::beginTransaction();
        try {
            // Generate Booking Code: BK-YYYYMMDD-XXX
            $date = now()->format('Ymd');
            $lastBooking = Booking::whereDate('created_at', now()->toDateString())
                ->orderBy('id', 'desc')
                ->first();

            $sequence = 1;
            if ($lastBooking) {
                $parts = explode('-', $lastBooking->booking_code);
                if (count($parts) === 3) {
                    $sequence = intval($parts[2]) + 1;
                }
            }
            $bookingCode = 'BK-' . $date . '-' . str_pad($sequence, 3, '0', STR_PAD_LEFT);

            // Create Booking
            $booking = Booking::create([
                'booking_code' => $bookingCode,
                'requester_id' => auth()->id(),
                'vehicle_id' => $request->vehicle_id,
                'driver_id' => $request->driver_id,
                'origin' => $request->origin,
                'destination' => $request->destination,
                'purpose' => $request->purpose,
                'start_datetime' => $request->start_datetime,
                'end_datetime' => $request->end_datetime,
                'current_approval_level' => 1,
                'status' => 'pending',
            ]);

            // Create Booking Approvals for Level 1 and Level 2
            BookingApproval::create([
                'booking_id' => $booking->id,
                'approver_id' => $request->approver_l1_id,
                'level' => 1,
                'status' => 'pending',
            ]);

            BookingApproval::create([
                'booking_id' => $booking->id,
                'approver_id' => $request->approver_l2_id,
                'level' => 2,
                'status' => 'pending',
            ]);

            // Log activity using Spatie Activity Log
            activity('booking_created')
                ->performedOn($booking)
                ->causedBy(auth()->user())
                ->log("Created booking request {$bookingCode}");

            DB::commit();

            return redirect()->route('admin.bookings.index')
                ->with('success', "Booking request {$bookingCode} successfully created!");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create booking: ' . $e->getMessage());
        }
    }

    public function show(Booking $booking)
    {
        $booking->load(['requester', 'vehicle', 'driver.user', 'approvals.approver']);
        
        $activities = DB::table('activity_log')
            ->where('subject_type', Booking::class)
            ->where('subject_id', $booking->id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($activity) {
                $causerName = 'System';
                if ($activity->causer_type && $activity->causer_id) {
                    $causer = $activity->causer_type::find($activity->causer_id);
                    if ($causer) {
                        $causerName = $causer->name;
                    }
                }
                $activity->causer_name = $causerName;
                return $activity;
            });

        return view('admin.bookings.show', compact('booking', 'activities'));
    }

    public function destroy(Booking $booking)
    {
        // Cancel Booking Action
        if (!in_array($booking->status, ['pending', 'partially_approved'])) {
            return back()->with('error', 'Only pending bookings can be cancelled.');
        }

        DB::beginTransaction();
        try {
            $booking->update(['status' => 'cancelled']);

            // Release vehicle/driver status if they were reserved (though they are only reserved on approval)
            // Just in case, update status
            activity('cancellation')
                ->performedOn($booking)
                ->causedBy(auth()->user())
                ->log("Cancelled booking request {$booking->booking_code}");

            DB::commit();

            return redirect()->route('admin.bookings.index')
                ->with('success', "Booking {$booking->booking_code} has been cancelled.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to cancel booking: ' . $e->getMessage());
        }
    }

    public function complete(Booking $booking)
    {
        if ($booking->status !== 'approved') {
            return back()->with('error', 'Only approved bookings can be completed.');
        }

        DB::beginTransaction();
        try {
            $booking->update(['status' => 'completed']);

            // Set vehicle and driver status back to available
            $booking->vehicle->update(['status' => 'available']);
            $booking->driver->update(['status' => 'available']);

            activity('completion')
                ->performedOn($booking)
                ->causedBy(auth()->user())
                ->log("Completed booking request {$booking->booking_code} and released vehicle & driver");

            DB::commit();

            return redirect()->route('admin.bookings.show', $booking->id)
                ->with('success', "Booking {$booking->booking_code} has been successfully completed and assets released.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to complete booking: ' . $e->getMessage());
        }
    }
}
