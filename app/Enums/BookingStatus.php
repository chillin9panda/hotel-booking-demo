<?php

namespace App\Enums;

enum BookingStatus: string
{
    case CHECKED_IN = "Checked-In";
    case CHECKED_OUT = "Checked-Out";
    case RESERVED = "Reserved";
    case CANCELLED = "Cancelled";
}
