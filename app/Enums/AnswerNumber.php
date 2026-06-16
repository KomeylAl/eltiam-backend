<?php

namespace App\Enums;

enum AnswerNumber: int
{
    case NotAtAll = 0;
    case VeryLittle = 1;
    case Moderate = 2;
    case High = 3;
    case VeryHigh = 4;
}
