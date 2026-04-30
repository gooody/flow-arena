<?php

namespace Modules\WorkflowEngine\Domain\Entities;
use App\Core\Contracts\AutomationAddOn\Entities\AutomationAddOnEntityInterface;

/**
 * Class WorkflowAutomationAddOnEntity
 * @package Modules\WorkflowEngine
 * @property string $automationAddOnOption
 */
class WorkflowAutomationAddOnEntity implements AutomationAddOnEntityInterface
{
    function __construct(
        private int $id,
        private int $automationId,
        private int $addOnId,
        private string $alias,
        private WorkflowAutomationAddOnOptionCollection $automationAddOnOption      
    )
    {}

    /**
     * Getter for $automationAddOnOption 
     * @return WorkflowAutomationAddOnOptionCollection
     */
    public function getAutomationAddOnOption(): WorkflowAutomationAddOnOptionCollection 
	{
        return $this->automationAddOnOption;
    }

    /**
     * Getter for $id 
     * @return int
     */
    public function getId(): int 
	{
        return $this->id;
    }

    /**
     * Getter for $automationId 
     * @return int
     */
    public function getAutomationId(): int 
	{
        return $this->automationId;
    }

    /**
     * Getter for $addOnId 
     * @return int
     */
    public function getAddOnId(): int 
	{
        return $this->addOnId;
    }

    /**
     * Getter for $alias 
     * @return string
     */
    public function getAlias(): string 
	{
        return $this->alias;
    }

}
