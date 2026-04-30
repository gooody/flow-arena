<?php

namespace Modules\Automations\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;

/**
 * Class AutomationsCreateDTO
 * @package Modules\Automations
 * @property string $title
 * @property int $addOnId
 */
class AutomationsCreateDTO extends AbstractDTO
{
    public function __construct(
        private string $title,
        private int $addOnId
    )
    { }

    /**
     * Getter for $title 
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Getter for $addOnId 
     * @return int
     */
    public function getAddOnId(): int
    {
        return $this->addOnId;
    }
}
