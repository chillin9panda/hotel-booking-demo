<?php

namespace App\Exports\Sheets;

use App\Enums\PaymentMethod;
use App\Models\BookingPayment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class PaymentsExportSheet implements FromCollection, WithHeadings, WithMapping, WithTitle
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
        $payments = BookingPayment::where('hotel_id', $this->hotelId)
            ->whereBetween('created_at', [$this->fromDate . " 00:00:00", $this->toDate . " 23:59:59"])
            ->get();

        $payments->push(['is_sum' => true, 'total' => $payments->sum('amount')]);
        return $payments;
    }

    public function title(): string
    {
        return 'Payments';
    }

    public function headings(): array
    {
        return ['No.', 'Method', 'Amount', 'Account ID', 'Transaction ID', 'Created At'];
    }

    public function map($p): array
    {
        if (is_array($p) && isset($p['is_sum'])) {
            return [
                '',
                'TOTAL SUM',
                number_format($p['total'], 2),
                '',
                '',
                ''
            ];
        }

        $this->rowNumber++;
        $methodValue = $p->method instanceof \App\Enums\PaymentMethod
            ? $p->method->value
            : $p->method;

        return [
            $this->rowNumber,
            $methodValue,
            $p->amount,
            $p->account,
            $p->transaction_id,
            $p->created_at ? $p->created_at->format('Y-m-d H:i') : ''
        ];
    }
}
