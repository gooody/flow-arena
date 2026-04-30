<?php

namespace App\Core\Enums;

enum AutomationStatus: int
{
    case AUTOMATION_STATUS_DISABLED = 0;
    case AUTOMATION_STATUS_DEVMODE = 1;
    case AUTOMATION_STATUS_ENABLED = 2;
}