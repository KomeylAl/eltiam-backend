<?php

namespace App\Enums;

enum RiskSourceType: string
{
    case Measurement = 'measurement';
    case Intervention = 'intervention';
}
