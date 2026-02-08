<?php

namespace App\Enums;

enum HotelStatus: string
{
    case ACTIVE = "Active";
    case SUSPENDED = "Suspended";
    case TRIAL = "Trial";
}



/**
 *Hotel subscription cycle types
 */
enum HotelBillingCycle: string
{
    case MONTHLY = "Monthly";
    case YEARLY = "Yearly";
}


enum HotelSubscriptionStatus: string
{

    case ACTIVE = "Active";
    case PAST_DUE = "Past Due";
    case TRIAL = "Trial";
}
