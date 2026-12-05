<?php

namespace App\Enums;

enum AvailabilityStatus: string
{
    case Available = 'available';
    case Rented = 'rented';
}
