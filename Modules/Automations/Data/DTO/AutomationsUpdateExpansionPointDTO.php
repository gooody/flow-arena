<?php

namespace Modules\Automations\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;

/**
 * Class AutomationsUpdateExpansionPointDTO
 * @package Modules\Automations
 * @property string $key
 * @property string $label
 */
class AutomationsUpdateExpansionPointDTO extends AbstractDTO
{
    public function __construct(
        private string $key,
        private string $label
    )
    { }

    /**
     * Getter for $key
     * @return string
     */
    public function getKey(): string
    {
        return $this->key;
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
