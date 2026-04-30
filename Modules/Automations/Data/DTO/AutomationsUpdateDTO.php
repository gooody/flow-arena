<?php

namespace Modules\Automations\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;

/**
 * Class AutomationsUpdateDTO
 * @package Modules\Automations
 * @property string $title
 * @property int $status
 */
class AutomationsUpdateDTO extends AbstractDTO
{
    public function __construct(
        private string $title,
        private int $status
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
     * Getter for $status 
     * @return int
     */
    public function getStatus(): int
    {
        return $this->status;
    }
}
