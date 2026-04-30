<?php

namespace Modules\Automations\Domain\Entities;
use App\Core\Contracts\AutomationAddOnOption\Entities\AutomationAddOnOptionEntityInterface;

/**
 * Class AutomationsLoadAutomationAddOnOptionsEntity
 * @package Modules\Automations
 * @property string $option
 * @property string $value
 */
class AutomationsLoadAutomationAddOnOptionsEntity implements AutomationAddOnOptionEntityInterface
{
    function __construct(
        private string $option,
        private string $value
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
     * @return string
     */
    public function getValue(): string 
	{
        return $this->value;
    }
}

