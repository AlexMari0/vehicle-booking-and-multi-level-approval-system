<?php

namespace App\Exports;

use App\Models\Booking;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BookingsExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    use Exportable;

    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $query = Booking::with(['requester', 'vehicle', 'driver.user', 'approvals.approver']);

        if (!empty($this->filters['start_date'])) {
            $query->where('start_datetime', '>=', $this->filters['start_date'] . ' 00:00:00');
        }

        if (!empty($this->filters['end_date'])) {
            $query->where('end_datetime', '<=', $this->filters['end_date'] . ' 23:59:59');
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['vehicle_id'])) {
            $query->where('vehicle_id', $this->filters['vehicle_id']);
        }

        if (!empty($this->filters['location_id'])) {
            $query->whereHas('requester', function ($q) {
                $q->where('location_id', $this->filters['location_id']);
            });
        }

        return $query->orderBy('created_at', 'desc');
    }

    public function headings(): array
    {
        return [
            'Booking Code',
            'Requester Name',
            'Requester Location',
            'Vehicle Plate',
            'Vehicle Details',
            'Driver Name',
            'Origin',
            'Destination',
            'Purpose of Trip',
            'Start Schedule',
            'End Schedule',
            'Booking Status',
            'Approvers Chain Progression'
        ];
    }

    /**
    * @var Booking $booking
    */
    public function map($booking): array
    {
        // Format approvals chain as string
        $approvalsList = $booking->approvals->sortBy('level')->map(function ($app) {
            return "L{$app->level}: {$app->approver->name} (" . strtoupper($app->status) . ")";
        })->join(' -> ');

        return [
            $booking->booking_code,
            $booking->requester->name,
            $booking->requester->location->name ?? 'N/A',
            $booking->vehicle->plate_number,
            $booking->vehicle->brand . ' ' . $booking->vehicle->model,
            $booking->driver->user->name,
            $booking->origin,
            $booking->destination,
            $booking->purpose,
            $booking->start_datetime,
            $booking->end_datetime,
            strtoupper(str_replace('_', ' ', $booking->status)),
            $approvalsList
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold and deep indigo
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F46E5']
                ]
            ],
        ];
    }
}
