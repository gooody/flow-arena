<?php

namespace Modules\WorkflowEngine\Domain\Entities;
use App\Core\Contracts\AutomationAddOnOption\Entities\AutomationAddOnOptionEntityInterface;

/**
 * Class WorkflowAutomationAddOnOptionEntity
 * @package Modules\WorkflowEngine
 * @property string $option
 * @property string $value
 */
class WorkflowAutomationAddOnOptionEntity implements AutomationAddOnOptionEntityInterface
{
    function __construct(
        private string $option,
        private string $value
    )
    {}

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

