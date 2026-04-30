<?php

namespace Modules\Automations\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;

/**
 * Class AutomationsCreateExpansionPointDTO
 * @package Modules\Automations
 * @property string|null $key
 * @property int $x
 * @property int $y
 * @property int|null $to
 */
class AutomationsCreateExpansionPointDTO extends AbstractDTO
{
    public function __construct(
        private string|null $key,
        private int $x,
        private int $y,
        private int|null $to,
        private string $label
    )
    { }

    /**
     * Getter for $key
     * @return string|null
     */
    public function getKey(): string|null
    {
        return $this->key;
    }

    /**
     * Getter for $x
     * @return int
     */
    public function getX(): int
    {
        return $this->x;
    }

    /**
     * Getter for $y
     * @return int
     */
    public function getY(): int
    {
        return $this->y;
    }

    /**
     * Getter for $to
     * @return int|null
     */
    public function getTo(): int|null
    {
        return $this->to;
    }

    /**
     * Getter for $label
     * @return string
     */
    public function getLabel(): string
    {
        return $this->label;
    }
    

    
}
