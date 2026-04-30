<?php

namespace Modules\Automations\Domain\Entities;
use App\Core\Contracts\Automation\Entities\AutomationEntityInterface;

/**
 * Class AutomationsLoadEntity
 * @package Modules\Automations
 * @property  int $id
 * @property  string $uniqid
 * @property  string $title
 * @property  int $status
 * @property  string $add_on_alias
 * @property  AutomationsLoadAutomationAddOnCollectionFactor $automationAddOn
 * @property  AutomationsLoadAutomationExpansionPointCollection $automationExpansionPoint
 */
class AutomationsLoadEntity implements AutomationEntityInterface
{
    function __construct(
        private int $id,
        private string $uniqid,
        private string $title,
        private int $status,
        private string $add_on_alias,
        private AutomationsLoadAutomationAddOnCollection $automationAddOn,
        private AutomationsLoadAutomationExpansionPointCollection $automationExpansionPoint
    )
    { }

    /**
     * Getter for $id 
     * @return int
     */
    public function getId(): int 
	{
        return $this->id;
    }

    /**
     * Getter for $uniqid 
     * @return string
     */
    public function getUniqid(): string 
	{
        return $this->uniqid;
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
     * Getter for $status 
     * @return int
     */
    public function getStatus(): int 
	{
        return $this->status;
    }

    /**
     * Getter for $add_on_alias 
     * @return string
     */
    public function getAddOnAlias(): string 
	{
        return $this->add_on_alias;
    }

    /**
     * Getter for $automationAddOn 
     * @return AutomationsLoadAutomationAddOnCollection
     */
    public function getAutomationAddOn(): AutomationsLoadAutomationAddOnCollection 
	{
        return $this->automationAddOn;
    }

    /**
     * Getter for $automationExpansionPoint 
     * @return AutomationsLoadAutomationExpansionPointCollection
     */
    public function getAutomationExpansionPoint(): AutomationsLoadAutomationExpansionPointCollection 
	{
        return $this->automationExpansionPoint;
    }
}
