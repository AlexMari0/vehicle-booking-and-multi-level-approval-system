<?php

namespace App\Http\Controllers\Approver;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingApproval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        // 1. Pending Approvals (Active Level matches Booking's Current Level)
        $pendingApprovals = BookingApproval::with(['booking.requester', 'booking.vehicle', 'booking.driver.user'])
            ->where('approver_id', $userId)
            ->where('status', 'pending')
            ->whereHas('booking', function($query) {
                $query->whereColumn('current_approval_level', 'booking_approvals.level')
                      ->whereIn('status', ['pending', 'partially_approved']);
            })
            ->latest()
            ->get();

        // 2. History of approvals acted by this approver
        $historyApprovals = BookingApproval::with(['booking.requester', 'booking.vehicle', 'booking.driver.user'])
            ->where('approver_id', $userId)
            ->where('status', '!=', 'pending')
            ->latest()
            ->get();

        return view('approver.approvals.index', compact('pendingApprovals', 'historyApprovals'));
    }

    public function show(BookingApproval $approval)
    {
        // Safety check to ensure this approver owns this approval
        if ($approval->approver_id !== auth()->id()) {
            abort(403, 'Unauthorized access.');
        }

        $approval->load(['booking.requester', 'booking.vehicle', 'booking.driver.user', 'booking.approvals.approver']);
        return view('approver.approvals.show', compact('approval'));
    }

    public function update(Request $request, BookingApproval $approval)
    {
        // Safety check
        if ($approval->approver_id !== auth()->id()) {
            abort(403, 'Unauthorized access.');
        }

        // Validate action
        $request->validate([
            'action' => 'required|in:approve,reject',
            'note' => 'nullable|string|max:1000',
        ]);

        $booking = $approval->booking;

        // Ensure booking is in active state and matching level
        if ($booking->current_approval_level !== $approval->level || !in_array($booking->status, ['pending', 'partially_approved'])) {
            return back()->with('error', 'This approval request is no longer active.');
        }

        DB::beginTransaction();
        try {
            $status = $request->action === 'approve' ? 'approved' : 'rejected';

            // 1. Update this approval row
            $approval->update([
                'status' => $status,
                'note' => $request->note,
                'acted_at' => now(),
            ]);

            if ($request->action === 'approve') {
                // Check if next level approval exists (Level + 1)
                $nextApproval = BookingApproval::where('booking_id', $booking->id)
                    ->where('level', $approval->level + 1)
                    ->first();

                if ($nextApproval) {
                    // Move to next level
                    $booking->update([
                        'current_approval_level' => $approval->level + 1,
                        'status' => 'partially_approved',
                    ]);

                    // Log activity
                    activity('approval')
                        ->performedOn($booking)
                        ->causedBy(auth()->user())
                        ->log("Approved Level {$approval->level} for booking {$booking->booking_code}. Forwarded to Level " . ($approval->level + 1));
                    
                    $msg = "Booking {$booking->booking_code} level {$approval->level} approved and forwarded to next level.";
                } else {
                    // No next level, finalize approval!
                    $booking->update([
                        'status' => 'approved',
                    ]);

                    // Reserve Vehicle and Driver
                    $booking->vehicle->update(['status' => 'in_use']);
                    $booking->driver->update(['status' => 'on_duty']);

                    // Log activity
                    activity('approval')
                        ->performedOn($booking)
                        ->causedBy(auth()->user())
                        ->log("Approved and finalized booking {$booking->booking_code}. Vehicle and driver are now reserved.");

                    $msg = "Booking {$booking->booking_code} fully approved. Vehicle {$booking->vehicle->plate_number} and driver {$booking->driver->user->name} reserved.";
                }
            } else {
                // Rejected
                $booking->update([
                    'status' => 'rejected',
                ]);

                // Log activity
                activity('rejection')
                    ->performedOn($booking)
                    ->causedBy(auth()->user())
                    ->log("Rejected booking {$booking->booking_code}");

                $msg = "Booking {$booking->booking_code} has been rejected.";
            }

            DB::commit();

            return redirect()->route('approver.approvals.index')->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to process approval: ' . $e->getMessage());
        }
    }
}
