<?php

namespace Modules\WorkflowEngine\Domain\Entities;
use App\Core\Contracts\AutomationExpansionPoint\Entities\AutomationExpansionPointEntityInterface;

/**
 * Class WorkflowAutomationExpansionPointEntity
 * @package Modules\WorkflowEngine
 * @property  int $fromAutomationAddOnId
 * @property  int $toAutomationAddOnId
 * @property  string $key
 */
class WorkflowAutomationExpansionPointEntity implements AutomationExpansionPointEntityInterface
{
    function __construct(
        private int $fromAutomationAddOnId,
        private int|null $toAutomationAddOnId,
        private string|null $key
    )
    {}

    /**
     * Getter for $fromAutomationAddOnId 
     * @return int
     */
    public function getFromAutomationAddOnId(): int 
	{
        return $this->fromAutomationAddOnId;
    }

    /**
     * Getter for $toAutomationAddOnId 
     * @return int|null
     */
    public function getToAutomationAddOnId(): int|null 
	{
        return $this->toAutomationAddOnId;
    }

    /**
     * Getter for $key 
     * @return string|null
     */
    public function getKey(): string|null
	{
        return $this->key;
    }
}
