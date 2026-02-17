<?php

namespace App\Exports\Sheets;

use App\Models\Booking;
use App\Enums\BookingStatus;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class BookingsExportSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    private $fromDate, $toDate, $hotelId, $rowNumber = 0;

    public function __construct($from, $to, $hotelId)
    {
        $this->fromDate = $from;
        $this->toDate = $to;
        $this->hotelId = $hotelId;
    }

    public function collection()
    {
        return Booking::with('room')->where('hotel_id', $this->hotelId)
            ->whereBetween('created_at', [$this->fromDate . " 00:00:00", $this->toDate . " 23:59:59"])
            ->get();
    }

    public function title(): string
    {
        return 'Bookings';
    }

    public function headings(): array
    {
        return ['No.', 'Room Name', 'Check-In', 'Check-Out', 'Adults', 'Children', 'Status', 'Created At'];
    }

    public function map($b): array
    {
        $this->rowNumber++;
        return [
            $this->rowNumber,
            $b->room->room_number ?? 'N/A',
            $b->check_in_date,
            $b->check_out_date,
            $b->adults,
            $b->children,
            $b->status instanceof BookingStatus ? $b->status->value : $b->status,
            $b->created_at->format('Y-m-d')
        ];
    }
}
