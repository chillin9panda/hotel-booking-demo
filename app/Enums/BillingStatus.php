<?php

namespace App\Enums;

enum BillingStatus: string
{
    case PENDING = "Pending";
    case PAID = "Paid";
    case CANCELLED = "Cancelled";
}
