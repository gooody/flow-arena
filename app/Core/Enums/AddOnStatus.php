<?php

namespace App\Core\Enums;

enum AddOnStatus: int
{
    case ADDON_STATUS_REMOVED = 0;
    case ADDON_STATUS_ENABLED = 1;
    case ADDON_STATUS_DISABLED = 2;

    const ADDON_STATUS_REMOVED_LABEL = "removed";
    const ADDON_STATUS_ENABLED_LABEL = "enabled";
    const ADDON_STATUS_DISABLED_LABEL = "disabled";

    public function label(): string
    {
        return match($this) {
            self::ADDON_STATUS_REMOVED => self::ADDON_STATUS_REMOVED_LABEL,
            self::ADDON_STATUS_ENABLED => self::ADDON_STATUS_ENABLED_LABEL,
            self::ADDON_STATUS_DISABLED => self::ADDON_STATUS_DISABLED_LABEL,
        };
    }

    public static function fromLabel(string $label): self
    {
        return match($label) {
            self::ADDON_STATUS_REMOVED_LABEL => self::ADDON_STATUS_REMOVED,
            self::ADDON_STATUS_ENABLED_LABEL => self::ADDON_STATUS_ENABLED,
            self::ADDON_STATUS_DISABLED_LABEL => self::ADDON_STATUS_DISABLED,
        };
    }
}