<?php

namespace Modules\WorkflowEngine\Domain\Entities;
use App\Core\Contracts\Automation\Entities\AutomationEntityInterface;

/**
 * Class WorkflowAutomationEntity
 * @package Modules\WorkflowEngine
 * @property int $id
 * @property string $title
 * @property WorkflowAutomationExpansionPointCollection $automationExpansionPoint
 * @property WorkflowAutomationAddOnCollection $automationAddOn
 * @property int $initialAutomationAddOnId
 */
class WorkflowAutomationEntity implements AutomationEntityInterface
{
    function __construct(
        private int $id,
        private string $title,
        private WorkflowAutomationExpansionPointCollection $automationExpansionPoint,
        private WorkflowAutomationAddOnCollection $automationAddOn,
        private int $initialAutomationAddOnId
    )
    {}

    /**
     * Getter for $id 
     * @return int
     */
    public function getId(): int 
	{
        return $this->id;
    }

    /**
     * Getter for $title 
     * @return string
     */
    public function getTitle(): string
	{
        return $this->title;
    }

    /**
     * Getter for $automationExpansionPoint 
     * @return WorkflowAutomationExpansionPointCollection
     */
    public function getAutomationExpansionPoint(): WorkflowAutomationExpansionPointCollection 
	{
        return $this->automationExpansionPoint;
    }

    /**
     * Getter for $automationAddOn 
     * @return WorkflowAutomationAddOnCollection
     */
    public function getAutomationAddOn(): WorkflowAutomationAddOnCollection 
	{
        return $this->automationAddOn;
    }

    /**
     * Getter for $initialAutomationAddOnId 
     * @return int
     */
    public function getInitialAutomationAddOnId(): int 
	{
        return $this->initialAutomationAddOnId;
    }
}
