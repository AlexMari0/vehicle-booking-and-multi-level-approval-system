<?php

namespace App\Http\Controllers\Approver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\BookingApproval;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // 1. Pending Approvals count (active level matches booking's current level)
        $pendingCount = BookingApproval::where('approver_id', $userId)
            ->where('status', 'pending')
            ->whereHas('booking', function ($q) {
                $q->whereColumn('current_approval_level', 'booking_approvals.level')
                  ->whereIn('status', ['pending', 'partially_approved']);
            })
            ->count();

        // 2. Total approvals acted as 'approved' this month
        $totalApprovalsThisMonth = BookingApproval::where('approver_id', $userId)
            ->where('status', 'approved')
            ->whereMonth('acted_at', now()->month)
            ->whereYear('acted_at', now()->year)
            ->count();

        // 3. Total rejections acted as 'rejected' this month
        $totalRejectionsThisMonth = BookingApproval::where('approver_id', $userId)
            ->where('status', 'rejected')
            ->whereMonth('acted_at', now()->month)
            ->whereYear('acted_at', now()->year)
            ->count();

        // 4. List of the latest pending approvals
        $latestPending = BookingApproval::with(['booking.requester', 'booking.vehicle', 'booking.driver.user'])
            ->where('approver_id', $userId)
            ->where('status', 'pending')
            ->whereHas('booking', function($query) {
                $query->whereColumn('current_approval_level', 'booking_approvals.level')
                      ->whereIn('status', ['pending', 'partially_approved']);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('approver.dashboard', compact(
            'pendingCount', 
            'totalApprovalsThisMonth', 
            'totalRejectionsThisMonth', 
            'latestPending'
        ));
    }
}
