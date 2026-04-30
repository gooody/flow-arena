<?php

namespace Modules\Automations\Domain\Entities;
use App\Core\Contracts\AutomationExpansionPoint\Entities\AutomationExpansionPointEntityInterface;

/**
 * Class AutomationsLoadAutomationExpansionPointEntity
 * @package Modules\Automations
 * @property  int $id
 * @property  int $fromAutomationAddOnId
 * @property  int|null $toAutomationAddOnId
 * @property  string|null $key
 * @property  string|null $label
 * @property  int $x
 * @property  int $y
 */
class AutomationsLoadAutomationExpansionPointEntity implements AutomationExpansionPointEntityInterface
{
    function __construct(
        private int $id,
        private int $fromAutomationAddOnId,
        private int|null $toAutomationAddOnId,
        private string|null $key,
        private string $label,
        private int $x,
        private int $y      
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

    /**
     * Getter for $label 
     * @return string
     */
    public function getLabel(): string 
	{
        return $this->label;
    }

    /**
     * Getter for $x 
     * @return int
     */
    public function getX(): int 
	{
        return $this->x;
    }

    /**
     * Getter for $y 
     * @return int
     */
    public function getY(): int 
	{
        return $this->y;
    }
}
