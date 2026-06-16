<?php

namespace App\Enums;

enum UserRole: string
{
    case Therapist = 'therapist';
    case Patient = 'patient';
}
