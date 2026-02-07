<?php

namespace App\Enums;

enum RoomStatus: string
{
    case BOOKED = "Booked";
    case RESERVED = "Reserved";
    case AVAILABLE = "Available";
    case UNAVAILABLE = "Unavailable";
}
