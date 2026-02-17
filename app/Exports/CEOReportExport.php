<?php

namespace App\Exports;

use App\Exports\Sheets\BookingsExportSheet;
use App\Exports\Sheets\PaymentsExportSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CEOReportExport implements WithMultipleSheets
{
    protected $fromDate, $toDate, $hotelId;

    public function __construct($fromDate, $toDate, $hotelId)
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
        $this->hotelId = $hotelId;
    }

    public function sheets(): array
    {
        return [
            new PaymentsExportSheet($this->fromDate, $this->toDate, $this->hotelId),
            new BookingsExportSheet($this->fromDate, $this->toDate, $this->hotelId),
        ];
    }
}
