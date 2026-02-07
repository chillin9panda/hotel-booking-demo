<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CASH = "Cash";
    case BANK = "Bank";
}
