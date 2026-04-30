<?php

namespace Modules\Automations\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;
use Modules\Automations\Data\DTO\ExpansionPointPositionData;

/**
 * Class AutomationsChangeExpansionPointPositionDTO
 * @package Modules\Automations
 * @property  int $id
 * @property  ExpansionPointPositionData $data
 */
class AutomationsChangeExpansionPointPositionDTO extends AbstractDTO
{
    public function __construct(
        private int $id,
        private int $x,
        private int $y
    )
    { }

    /**
     * Getter for $id 
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Getter for $data['x']
     * @return int
     */
    public function getX(): int
    {
        return $this->x;
    }

    /**
     * Getter for $data['y']
     * @return int
     */
    public function getY(): int
    {
        return $this->y;
    }
}
