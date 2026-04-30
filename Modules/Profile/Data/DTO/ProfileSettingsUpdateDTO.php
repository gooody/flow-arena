<?php

namespace Modules\Profile\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;

/**
 * Class ProfileSettingsUpdateDTO
 * @package Modules\Profile
 * @property string $name
 * @property string $value
 */
class ProfileSettingsUpdateDTO extends AbstractDTO
{
    public function __construct( 
        private string $name, 
        private string $value 
    )
    { }

    /**
     * Getter for $name 
     * @return string
     */
    public function getName(): string 
	{
        return $this->name;
    }

    /**
     * Getter for $value 
     * @return string
     */
    public function getValue(): string 
	{
        return $this->value;
    }
}
