<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingApproval;
use App\Models\Driver;
use App\Models\Location;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $approver1;
    protected User $approver2;
    protected Vehicle $vehicle;
    protected Driver $driver;

    protected function setUp(): void
    {
        parent::setUp();

        $location = Location::create([
            'name' => 'Head Office',
            'type' => 'head_office',
        ]);

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'location_id' => $location->id,
        ]);

        $this->approver1 = User::create([
            'name' => 'Approver Level 1',
            'email' => 'approver1@example.com',
            'password' => bcrypt('password'),
            'role' => 'approver',
            'level' => 1,
            'location_id' => $location->id,
        ]);

        $this->approver2 = User::create([
            'name' => 'Approver Level 2',
            'email' => 'approver2@example.com',
            'password' => bcrypt('password'),
            'role' => 'approver',
            'level' => 2,
            'location_id' => $location->id,
        ]);

        $this->vehicle = Vehicle::create([
            'brand' => 'Toyota',
            'model' => 'Innova',
            'plate_number' => 'B1234ABC',
            'ownership' => 'owned',
            'type' => 'passenger',
            'year' => 2022,
            'location_id' => $location->id,
            'status' => 'available',
        ]);

        $driverUser = User::create([
            'name' => 'Driver User',
            'email' => 'driver@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'location_id' => $location->id,
        ]);

        $this->driver = Driver::create([
            'user_id' => $driverUser->id,
            'license_number' => '1234-5678-9012',
            'license_expiry' => now()->addYears(2)->toDateString(),
            'status' => 'available',
        ]);
    }

    public function test_non_admin_cannot_access_bookings_management()
    {
        $response = $this->actingAs($this->approver1)->get(route('admin.bookings.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_create_booking_request()
    {
        $response = $this->actingAs($this->admin)->post(route('admin.bookings.store'), [
            'vehicle_id' => $this->vehicle->id,
            'driver_id' => $this->driver->id,
            'origin' => 'Head Office',
            'destination' => 'Mine Site A',
            'purpose' => 'Inspection',
            'start_datetime' => now()->addDay()->format('Y-m-d H:i:s'),
            'end_datetime' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'approver_l1_id' => $this->approver1->id,
            'approver_l2_id' => $this->approver2->id,
        ]);

        $response->assertRedirect(route('admin.bookings.index'));
        $response->assertSessionHas('success');

        // Check Booking in Database
        $booking = Booking::first();
        $this->assertNotNull($booking);
        $this->assertStringStartsWith('BK-', $booking->booking_code);
        $this->assertEquals('pending', $booking->status);
        $this->assertEquals(1, $booking->current_approval_level);

        // Check Approvals in Database
        $this->assertDatabaseCount('booking_approvals', 2);
        $this->assertDatabaseHas('booking_approvals', [
            'booking_id' => $booking->id,
            'approver_id' => $this->approver1->id,
            'level' => 1,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('booking_approvals', [
            'booking_id' => $booking->id,
            'approver_id' => $this->approver2->id,
            'level' => 2,
            'status' => 'pending',
        ]);
    }

    public function test_multi_level_approval_workflow()
    {
        // 1. Create a booking request
        $booking = Booking::create([
            'booking_code' => 'BK-20260518-001',
            'requester_id' => $this->admin->id,
            'vehicle_id' => $this->vehicle->id,
            'driver_id' => $this->driver->id,
            'origin' => 'Head Office',
            'destination' => 'Mine Site A',
            'purpose' => 'Inspection',
            'start_datetime' => now()->addDay(),
            'end_datetime' => now()->addDays(2),
            'current_approval_level' => 1,
            'status' => 'pending',
        ]);

        $approval1 = BookingApproval::create([
            'booking_id' => $booking->id,
            'approver_id' => $this->approver1->id,
            'level' => 1,
            'status' => 'pending',
        ]);

        $approval2 = BookingApproval::create([
            'booking_id' => $booking->id,
            'approver_id' => $this->approver2->id,
            'level' => 2,
            'status' => 'pending',
        ]);

        // 2. Approver 1 approves Level 1
        $response = $this->actingAs($this->approver1)->post(route('approver.approvals.update', $approval1->id), [
            'action' => 'approve',
            'note' => 'Looks good',
        ]);

        $response->assertRedirect(route('approver.approvals.index'));
        
        $booking->refresh();
        $approval1->refresh();

        $this->assertEquals('partially_approved', $booking->status);
        $this->assertEquals(2, $booking->current_approval_level);
        $this->assertEquals('approved', $approval1->status);
        $this->assertEquals('Looks good', $approval1->note);

        // 3. Approver 2 approves Level 2 (Final approval)
        $response = $this->actingAs($this->approver2)->post(route('approver.approvals.update', $approval2->id), [
            'action' => 'approve',
            'note' => 'Approved fully',
        ]);

        $response->assertRedirect(route('approver.approvals.index'));

        $booking->refresh();
        $approval2->refresh();
        $this->vehicle->refresh();
        $this->driver->refresh();

        $this->assertEquals('approved', $booking->status);
        $this->assertEquals('approved', $approval2->status);
        $this->assertEquals('Approved fully', $approval2->note);

        // Vehicle and driver should be reserved (in_use, on_duty)
        $this->assertEquals('in_use', $this->vehicle->status);
        $this->assertEquals('on_duty', $this->driver->status);
    }

    public function test_approval_rejection_workflow()
    {
        // 1. Create a booking request
        $booking = Booking::create([
            'booking_code' => 'BK-20260518-002',
            'requester_id' => $this->admin->id,
            'vehicle_id' => $this->vehicle->id,
            'driver_id' => $this->driver->id,
            'origin' => 'Head Office',
            'destination' => 'Mine Site A',
            'purpose' => 'Inspection',
            'start_datetime' => now()->addDay(),
            'end_datetime' => now()->addDays(2),
            'current_approval_level' => 1,
            'status' => 'pending',
        ]);

        $approval1 = BookingApproval::create([
            'booking_id' => $booking->id,
            'approver_id' => $this->approver1->id,
            'level' => 1,
            'status' => 'pending',
        ]);

        // 2. Approver 1 rejects Level 1
        $response = $this->actingAs($this->approver1)->post(route('approver.approvals.update', $approval1->id), [
            'action' => 'reject',
            'note' => 'No vehicles available today',
        ]);

        $response->assertRedirect(route('approver.approvals.index'));

        $booking->refresh();
        $approval1->refresh();
        $this->vehicle->refresh();
        $this->driver->refresh();

        $this->assertEquals('rejected', $booking->status);
        $this->assertEquals('rejected', $approval1->status);
        $this->assertEquals('No vehicles available today', $approval1->note);

        // Vehicle and driver should NOT be reserved
        $this->assertEquals('available', $this->vehicle->status);
        $this->assertEquals('available', $this->driver->status);
    }

    public function test_admin_dashboard_charts_json_endpoint()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard.chart-data'));
        
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'bookings' => ['labels', 'data'],
            'vehicles' => ['labels', 'data'],
            'fuel' => ['labels', 'data']
        ]);
    }

    public function test_reports_filtering_and_excel_export()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.reports.index', [
            'status' => 'pending',
            'vehicle_id' => $this->vehicle->id
        ]));
        
        $response->assertStatus(200);
        $response->assertViewHas('bookings');

        // Test Export
        $exportResponse = $this->actingAs($this->admin)->get(route('admin.reports.export'));
        $exportResponse->assertStatus(200);
        $exportResponse->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_activity_logs_rendering_and_search()
    {
        activity('booking')
            ->performedOn($this->vehicle)
            ->causedBy($this->admin)
            ->log('Test vehicle activity logged');

        $response = $this->actingAs($this->admin)->get(route('admin.activity-logs.index', [
            'search' => 'Test vehicle activity'
        ]));
        
        $response->assertStatus(200);
        $response->assertViewHas('logs');
    }

    public function test_non_admin_cannot_access_reports_and_logs()
    {
        $response1 = $this->actingAs($this->approver1)->get(route('admin.reports.index'));
        $response1->assertStatus(403);

        $response2 = $this->actingAs($this->approver1)->get(route('admin.activity-logs.index'));
        $response2->assertStatus(403);
    }

    public function test_full_end_to_end_workflow_to_completion()
    {
        // 1. Admin creates a booking request
        $booking = Booking::create([
            'booking_code' => 'BK-E2E-001',
            'requester_id' => $this->admin->id,
            'vehicle_id' => $this->vehicle->id,
            'driver_id' => $this->driver->id,
            'origin' => 'Head Office',
            'destination' => 'Mine Site B',
            'purpose' => 'System Integration Test',
            'start_datetime' => now()->addDay(),
            'end_datetime' => now()->addDays(2),
            'current_approval_level' => 1,
            'status' => 'pending',
        ]);

        $approval1 = BookingApproval::create([
            'booking_id' => $booking->id,
            'approver_id' => $this->approver1->id,
            'level' => 1,
            'status' => 'pending',
        ]);

        $approval2 = BookingApproval::create([
            'booking_id' => $booking->id,
            'approver_id' => $this->approver2->id,
            'level' => 2,
            'status' => 'pending',
        ]);

        // 2. L1 Approver approves Level 1
        $this->actingAs($this->approver1)->post(route('approver.approvals.update', $approval1->id), [
            'action' => 'approve',
            'note' => 'Supervisor Approved',
        ]);

        // 3. L2 Approver approves Level 2
        $this->actingAs($this->approver2)->post(route('approver.approvals.update', $approval2->id), [
            'action' => 'approve',
            'note' => 'Head of Office Approved',
        ]);

        $booking->refresh();
        $this->vehicle->refresh();
        $this->driver->refresh();

        $this->assertEquals('approved', $booking->status);
        $this->assertEquals('in_use', $this->vehicle->status);
        $this->assertEquals('on_duty', $this->driver->status);

        // 4. Admin marks the booking as completed
        $response = $this->actingAs($this->admin)->post(route('admin.bookings.complete', $booking->id));

        $response->assertRedirect(route('admin.bookings.show', $booking->id));
        $response->assertSessionHas('success');

        $booking->refresh();
        $this->vehicle->refresh();
        $this->driver->refresh();

        $this->assertEquals('completed', $booking->status);
        $this->assertEquals('available', $this->vehicle->status);
        $this->assertEquals('available', $this->driver->status);

        // Check activity logs
        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'completion',
            'subject_type' => Booking::class,
            'subject_id' => $booking->id,
            'description' => "Completed booking request {$booking->booking_code} and released vehicle & driver"
        ]);
    }
}
