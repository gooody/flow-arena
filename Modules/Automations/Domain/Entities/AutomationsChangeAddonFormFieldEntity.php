<?php

namespace Modules\Automations\Domain\Entities;
use App\Core\Contracts\AutomationAddOnOption\Entities\AutomationAddOnOptionEntityInterface;

/**
 * Class AutomationsChangeAddonFormFieldEntity
 * @package Modules\Automations
 * @property  int $automationId
 * @property  int $addonId
 * @property  string $option1
 * @property  string $value1
 */
class AutomationsChangeAddonFormFieldEntity implements AutomationAddOnOptionEntityInterface
{
    function __construct(
        private int $automationId,
        private int $addonId,
        private string $option,
        private string $value      
    )
    { }

    /**
     * Getter for $automationId 
     * @return int
     */
    public function getAutomationId(): int 
	{
        return $this->automationId;
    }

    /**
     * Getter for $addonId 
     * @return int
     */
    public function getAddonId(): int 
	{
        return $this->addonId;
    }

    /**
     * Getter for $option1 
     * @return string
     */
    public function getOption(): string 
	{
        return $this->option;
    }

    /**
     * Getter for $value1 
     * @return string
     */
    public function getValue(): string 
	{
        return $this->value;
    }
}
