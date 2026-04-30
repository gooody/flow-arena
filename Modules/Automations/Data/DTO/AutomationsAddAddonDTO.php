<?php

namespace Modules\Automations\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;

/**
 * Class AutomationsAddAddonDTO
 * @package Modules\Automations
 * @property int $addOnId
 * @property int $expansionPointId
 * @property int $from
 * @property int|null $to
 * @property int $x
 * @property int $y
 */
class AutomationsAddAddonDTO extends AbstractDTO
{
    public function __construct(
        private int $addOnId,
        private int $expansionPointId,
        private int $from,
        private int|null $to,
        private int $x,
        private int $y
    )
    { }

    /**
     * Getter for $addOnId
     * @return int
     */
    public function getAddOnId(): int
    {
        return $this->addOnId;
    }

    /**
     * Getter for $expansionPointId
     * @return int
     */
    public function getExpansionPointId(): int
    {
        return $this->expansionPointId;
    }

    /**
     * Getter for $from
     * @return int
     */
    public function getFrom(): int
    {
        return $this->from;
    }

    /**
     * Getter for $to
     * @return int
     */
    public function getTo(): int|null
    {
        return $this->to;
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
    public function getY(): int|null
    {
        return $this->y;
    }
}
