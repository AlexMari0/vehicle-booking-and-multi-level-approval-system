<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Models\BookingApproval;
use App\Models\Vehicle;
use App\Models\Driver;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        // Truncate tables to allow safe fresh seeding
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        BookingApproval::truncate();
        Booking::truncate();
        DB::table('activity_log')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Reset vehicle and driver statuses to realistic starting states
        Vehicle::find(1)->update(['status' => 'in_use']); // Toyota Innova is in use for approved trip
        Vehicle::find(2)->update(['status' => 'available']);
        Vehicle::find(3)->update(['status' => 'available']);

        Driver::find(1)->update(['status' => 'on_duty']); // John Doe is on duty
        Driver::find(2)->update(['status' => 'available']);

        $now = Carbon::now();

        // 10 Detailed realistic booking templates spread over the past 30 days
        $templates = [
            [
                'booking_code' => 'BK-20260418-001',
                'requester_id' => 1, // Admin
                'vehicle_id' => 1, // Toyota Innova
                'driver_id' => 1, // John Doe
                'origin' => 'Head Office Jakarta',
                'destination' => 'Mine Site Alpha',
                'purpose' => 'Monthly heavy fleet site safety audit and inspections.',
                'start_datetime' => '2026-04-19 08:00:00',
                'end_datetime' => '2026-04-20 18:00:00',
                'current_approval_level' => 2,
                'status' => 'completed',
                'created_at' => '2026-04-18 09:15:00',
                'approvals' => [
                    [
                        'level' => 1,
                        'approver_id' => 2, // L1 Supervisor
                        'status' => 'approved',
                        'note' => 'All safety checklists verified. Innova ready.',
                        'acted_at' => '2026-04-18 10:45:00',
                    ],
                    [
                        'level' => 2,
                        'approver_id' => 3, // L2 Head of Office
                        'status' => 'approved',
                        'note' => 'Approved for site deployment. Drive carefully.',
                        'acted_at' => '2026-04-18 14:30:00',
                    ]
                ],
                'completed_at' => '2026-04-20 18:15:00'
            ],
            [
                'booking_code' => 'BK-20260422-001',
                'requester_id' => 1,
                'vehicle_id' => 2, // Mitsubishi Triton
                'driver_id' => 2, // Jane Smith
                'origin' => 'Branch Office Makassar',
                'destination' => 'Mine Site Beta',
                'purpose' => 'Convey heavy machinery hydraulic replacement parts to mine field.',
                'start_datetime' => '2026-04-23 07:00:00',
                'end_datetime' => '2026-04-23 17:00:00',
                'current_approval_level' => 2,
                'status' => 'completed',
                'created_at' => '2026-04-22 08:30:00',
                'approvals' => [
                    [
                        'level' => 1,
                        'approver_id' => 2,
                        'status' => 'approved',
                        'note' => 'Cargo capacity and load weight cleared. Triton is ready.',
                        'acted_at' => '2026-04-22 10:00:00',
                    ],
                    [
                        'level' => 2,
                        'approver_id' => 3,
                        'status' => 'approved',
                        'note' => 'Logistics critical path cleared. Approved for transit.',
                        'acted_at' => '2026-04-22 12:45:00',
                    ]
                ],
                'completed_at' => '2026-04-23 17:30:00'
            ],
            [
                'booking_code' => 'BK-20260425-001',
                'requester_id' => 1,
                'vehicle_id' => 1,
                'driver_id' => 1,
                'origin' => 'Head Office Jakarta',
                'destination' => 'Mine Site Gamma Warehouse',
                'purpose' => 'Routine administrative inventory collection and cataloging.',
                'start_datetime' => '2026-04-26 09:00:00',
                'end_datetime' => '2026-04-26 15:00:00',
                'current_approval_level' => 1,
                'status' => 'rejected',
                'created_at' => '2026-04-25 11:00:00',
                'approvals' => [
                    [
                        'level' => 1,
                        'approver_id' => 2,
                        'status' => 'rejected',
                        'note' => 'Driver John Doe has scheduled mandatory fleet rest hours. Rejected.',
                        'acted_at' => '2026-04-25 13:30:00',
                    ],
                    [
                        'level' => 2,
                        'approver_id' => 3,
                        'status' => 'pending',
                        'note' => null,
                        'acted_at' => null,
                    ]
                ]
            ],
            [
                'booking_code' => 'BK-20260501-001',
                'requester_id' => 1,
                'vehicle_id' => 3, // Honda CR-V
                'driver_id' => 2,
                'origin' => 'Mine Site Delta',
                'destination' => 'Branch Office Makassar',
                'purpose' => 'Geotechnical core soil samples dispatch for regional laboratory analysis.',
                'start_datetime' => '2026-05-02 08:00:00',
                'end_datetime' => '2026-05-03 16:00:00',
                'current_approval_level' => 2,
                'status' => 'completed',
                'created_at' => '2026-05-01 10:15:00',
                'approvals' => [
                    [
                        'level' => 1,
                        'approver_id' => 2,
                        'status' => 'approved',
                        'note' => 'Soil sample packaging and containment verified for road transit.',
                        'acted_at' => '2026-05-01 11:30:00',
                    ],
                    [
                        'level' => 2,
                        'approver_id' => 3,
                        'status' => 'approved',
                        'note' => 'Approved. Lab results are on critical time path.',
                        'acted_at' => '2026-05-01 15:00:00',
                    ]
                ],
                'completed_at' => '2026-05-03 16:45:00'
            ],
            [
                'booking_code' => 'BK-20260505-001',
                'requester_id' => 1,
                'vehicle_id' => 1,
                'driver_id' => 1,
                'origin' => 'Head Office Jakarta',
                'destination' => 'Mine Site Epsilon',
                'purpose' => 'VIP Client Site tour and field operations briefing.',
                'start_datetime' => '2026-05-07 08:00:00',
                'end_datetime' => '2026-05-08 17:00:00',
                'current_approval_level' => 2,
                'status' => 'rejected',
                'created_at' => '2026-05-05 14:00:00',
                'approvals' => [
                    [
                        'level' => 1,
                        'approver_id' => 2,
                        'status' => 'approved',
                        'note' => 'VIP booking cleared from Supervisor side.',
                        'acted_at' => '2026-05-05 15:30:00',
                    ],
                    [
                        'level' => 2,
                        'approver_id' => 3,
                        'status' => 'rejected',
                        'note' => 'Toyota Innova has an unresolved steering column telemetry issue. Select another vehicle for VIP safety.',
                        'acted_at' => '2026-05-06 09:15:00',
                    ]
                ]
            ],
            [
                'booking_code' => 'BK-20260510-001',
                'requester_id' => 1,
                'vehicle_id' => 2,
                'driver_id' => 2,
                'origin' => 'Mine Site Zeta',
                'destination' => 'Mine Site Alpha',
                'purpose' => 'Transfer critical emergency backup generator unit.',
                'start_datetime' => '2026-05-11 06:00:00',
                'end_datetime' => '2026-05-11 18:00:00',
                'current_approval_level' => 2,
                'status' => 'completed',
                'created_at' => '2026-05-10 13:00:00',
                'approvals' => [
                    [
                        'level' => 1,
                        'approver_id' => 2,
                        'status' => 'approved',
                        'note' => 'Triton generator load secured.',
                        'acted_at' => '2026-05-10 14:30:00',
                    ],
                    [
                        'level' => 2,
                        'approver_id' => 3,
                        'status' => 'approved',
                        'note' => 'Emergency generator critical for Alpha. Approved.',
                        'acted_at' => '2026-05-10 16:45:00',
                    ]
                ],
                'completed_at' => '2026-05-11 18:30:00'
            ],
            [
                'booking_code' => 'BK-20260512-001',
                'requester_id' => 1,
                'vehicle_id' => 3,
                'driver_id' => 1,
                'origin' => 'Head Office Jakarta',
                'destination' => 'Branch Office Makassar',
                'purpose' => 'Deliver physical legal and accounting ledgers.',
                'start_datetime' => '2026-05-14 09:00:00',
                'end_datetime' => '2026-05-15 17:00:00',
                'current_approval_level' => 1,
                'status' => 'cancelled',
                'created_at' => '2026-05-12 11:20:00',
                'approvals' => [
                    [
                        'level' => 1,
                        'approver_id' => 2,
                        'status' => 'pending',
                        'note' => null,
                        'acted_at' => null,
                    ],
                    [
                        'level' => 2,
                        'approver_id' => 3,
                        'status' => 'pending',
                        'note' => null,
                        'acted_at' => null,
                    ]
                ],
                'cancelled_at' => '2026-05-13 10:00:00'
            ],
            [
                'booking_code' => 'BK-20260515-001',
                'requester_id' => 1,
                'vehicle_id' => 1, // Toyota Innova
                'driver_id' => 1, // John Doe
                'origin' => 'Head Office Jakarta',
                'destination' => 'Mine Site Beta',
                'purpose' => 'Senior regional environmental compliance team safety inspections.',
                'start_datetime' => '2026-05-16 08:00:00',
                'end_datetime' => '2026-05-20 18:00:00',
                'current_approval_level' => 2,
                'status' => 'approved',
                'created_at' => '2026-05-15 09:00:00',
                'approvals' => [
                    [
                        'level' => 1,
                        'approver_id' => 2,
                        'status' => 'approved',
                        'note' => 'Environmental compliance route cleared.',
                        'acted_at' => '2026-05-15 10:30:00',
                    ],
                    [
                        'level' => 2,
                        'approver_id' => 3,
                        'status' => 'approved',
                        'note' => 'Fully approved for deployment.',
                        'acted_at' => '2026-05-15 14:00:00',
                    ]
                ]
            ],
            [
                'booking_code' => 'BK-20260516-001',
                'requester_id' => 1,
                'vehicle_id' => 3,
                'driver_id' => 2,
                'origin' => 'Branch Office Makassar',
                'destination' => 'Mine Site Delta',
                'purpose' => 'Shift supervisor crew rotation shift change.',
                'start_datetime' => '2026-05-18 07:00:00',
                'end_datetime' => '2026-05-22 17:00:00',
                'current_approval_level' => 2,
                'status' => 'partially_approved',
                'created_at' => '2026-05-16 14:15:00',
                'approvals' => [
                    [
                        'level' => 1,
                        'approver_id' => 2,
                        'status' => 'approved',
                        'note' => 'Supervisor rotation shift confirmed. L1 cleared.',
                        'acted_at' => '2026-05-16 16:30:00',
                    ],
                    [
                        'level' => 2,
                        'approver_id' => 3,
                        'status' => 'pending',
                        'note' => null,
                        'acted_at' => null,
                    ]
                ]
            ],
            [
                'booking_code' => 'BK-20260518-001',
                'requester_id' => 1,
                'vehicle_id' => 2,
                'driver_id' => 1,
                'origin' => 'Head Office Jakarta',
                'destination' => 'Mine Site Alpha',
                'purpose' => 'Dispatch emergency mechanical repair tooling kits.',
                'start_datetime' => '2026-05-19 08:00:00',
                'end_datetime' => '2026-05-19 16:00:00',
                'current_approval_level' => 1,
                'status' => 'pending',
                'created_at' => '2026-05-18 09:00:00',
                'approvals' => [
                    [
                        'level' => 1,
                        'approver_id' => 2,
                        'status' => 'pending',
                        'note' => null,
                        'acted_at' => null,
                    ],
                    [
                        'level' => 2,
                        'approver_id' => 3,
                        'status' => 'pending',
                        'note' => null,
                        'acted_at' => null,
                    ]
                ]
            ]
        ];

        // Seed bookings, approvals, and backdated Spatie activity logs
        foreach ($templates as $t) {
            $booking = Booking::create([
                'booking_code' => $t['booking_code'],
                'requester_id' => $t['requester_id'],
                'vehicle_id' => $t['vehicle_id'],
                'driver_id' => $t['driver_id'],
                'origin' => $t['origin'],
                'destination' => $t['destination'],
                'purpose' => $t['purpose'],
                'start_datetime' => $t['start_datetime'],
                'end_datetime' => $t['end_datetime'],
                'current_approval_level' => $t['current_approval_level'],
                'status' => $t['status'],
                'created_at' => Carbon::parse($t['created_at']),
                'updated_at' => Carbon::parse($t['created_at']),
            ]);

            // Add creation activity log
            DB::table('activity_log')->insert([
                'log_name' => 'booking_created',
                'description' => "Created booking request {$t['booking_code']}",
                'subject_type' => Booking::class,
                'subject_id' => $booking->id,
                'causer_type' => \App\Models\User::class,
                'causer_id' => $t['requester_id'],
                'properties' => '[]',
                'created_at' => Carbon::parse($t['created_at']),
                'updated_at' => Carbon::parse($t['created_at']),
            ]);

            // Add approvals and corresponding action logs
            foreach ($t['approvals'] as $app) {
                BookingApproval::create([
                    'booking_id' => $booking->id,
                    'approver_id' => $app['approver_id'],
                    'level' => $app['level'],
                    'status' => $app['status'],
                    'note' => $app['note'],
                    'acted_at' => $app['acted_at'] ? Carbon::parse($app['acted_at']) : null,
                    'created_at' => Carbon::parse($t['created_at']),
                    'updated_at' => $app['acted_at'] ? Carbon::parse($app['acted_at']) : Carbon::parse($t['created_at']),
                ]);

                // If approved or rejected, write backdated approval activity log
                if ($app['status'] !== 'pending' && $app['acted_at']) {
                    $logTime = Carbon::parse($app['acted_at']);
                    
                    if ($app['status'] === 'approved') {
                        // Check if it forwarded or finalized
                        $isFinal = ($app['level'] == 2);
                        if (!$isFinal) {
                            $desc = "Approved Level {$app['level']} for booking {$t['booking_code']}. Forwarded to Level " . ($app['level'] + 1);
                        } else {
                            $desc = "Approved and finalized booking {$t['booking_code']}. Vehicle and driver are now reserved.";
                        }
                    } else {
                        $desc = "Rejected booking {$t['booking_code']}";
                    }

                    DB::table('activity_log')->insert([
                        'log_name' => $app['status'] === 'approved' ? 'approval' : 'rejection',
                        'description' => $desc,
                        'subject_type' => Booking::class,
                        'subject_id' => $booking->id,
                        'causer_type' => \App\Models\User::class,
                        'causer_id' => $app['approver_id'],
                        'properties' => '[]',
                        'created_at' => $logTime,
                        'updated_at' => $logTime,
                    ]);
                }
            }

            // If cancelled, write cancellation log
            if ($t['status'] === 'cancelled' && isset($t['cancelled_at'])) {
                $cancelTime = Carbon::parse($t['cancelled_at']);
                DB::table('activity_log')->insert([
                    'log_name' => 'cancellation',
                    'description' => "Cancelled booking request {$t['booking_code']}",
                    'subject_type' => Booking::class,
                    'subject_id' => $booking->id,
                    'causer_type' => \App\Models\User::class,
                    'causer_id' => 1, // Admin
                    'properties' => '[]',
                    'created_at' => $cancelTime,
                    'updated_at' => $cancelTime,
                ]);
            }

            // If completed, write trip completion log
            if ($t['status'] === 'completed' && isset($t['completed_at'])) {
                $completeTime = Carbon::parse($t['completed_at']);
                DB::table('activity_log')->insert([
                    'log_name' => 'completion',
                    'description' => "Completed booking request {$t['booking_code']} and released vehicle & driver",
                    'subject_type' => Booking::class,
                    'subject_id' => $booking->id,
                    'causer_type' => \App\Models\User::class,
                    'causer_id' => 1, // Admin
                    'properties' => '[]',
                    'created_at' => $completeTime,
                    'updated_at' => $completeTime,
                ]);
            }
        }
    }
}
