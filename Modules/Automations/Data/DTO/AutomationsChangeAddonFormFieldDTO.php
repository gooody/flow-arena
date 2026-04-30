<?php

namespace Modules\Automations\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;

/**
 * Class AutomationsChangeAddonFormFieldDTO
 * @package Modules\Automations
 * @property string $option
 * @property string|int $value
 */
class AutomationsChangeAddonFormFieldDTO extends AbstractDTO
{
    public function __construct(
        private string $option,
        private string|int $value
    )
    { }

    /**
     * Getter for $option 
     * @return string
     */
    public function getOption(): string
    {
        return $this->option;
    }

    /**
     * Getter for $value 
     * @return string|int
     */
    public function getValue(): string|int
    {
        return $this->value;
    }
}
