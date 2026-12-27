<?php

namespace App\Enums;

enum ListingStatus: string
{
    case Active = 'active';
    // Tiene una propuesta aceptada
    case Reserved = 'reserved';
    case Completed = 'completed';
    case Withdrawn = 'withdrawn';
}
