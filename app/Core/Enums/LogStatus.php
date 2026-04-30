<?php

namespace App\Core\Enums;

enum LogStatus: int
{
    case LOG_STATUS_SUCCESS = 1;
    case LOG_STATUS_WARNING = 2;
    case LOG_STATUS_ERROR = 3;
}