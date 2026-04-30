<?php

namespace Modules\Automations\Domain\Entities;
use App\Core\Contracts\AutomationExpansionPoint\Entities\AutomationExpansionPointEntityInterface;

/**
 * Class AutomationsCreateExpansionPointEntity
 * @package Modules\Automations
 * @property  int $id
 * @property  int $automationId
 * @property  int $fromAutomationAddOnId
 * @property  ?int $toAutomationAddOnId
 * @property  int $x
 * @property  int $y
 * @property  string|null $key
 * @property  string|null $label
 */
class AutomationsCreateExpansionPointEntity implements AutomationExpansionPointEntityInterface
{
    private int $id;
    
    function __construct(
        private int $automationId,
        private int $fromAutomationAddOnId,
        private ?int $toAutomationAddOnId,
        private int $x,
        private int $y,
        private string|null $key,
        private string $label
    )
    {}

    /**
     * Getter for $automationId 
     * @return int
     */
    public function getId(): int 
	{
        return $this->id;
    }

    /**
     * Setter for $automationId 
     * @return self
     */
    public function setId(int $id): self
	{
        $this->id = $id;
        return $this;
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
     * Setter for $automationId 
     * @return self
     */
    public function setAutomationId(int $automationId): self
	{
        $this->automationId = $automationId;
        return $this;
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
     * Setter for $fromAutomationAddOnId 
     * @return self
     */
    public function setFromAutomationAddOnId(int $fromAutomationAddOnId): self
	{
        $this->fromAutomationAddOnId = $fromAutomationAddOnId;
        return $this;
    }

    /**
     * Getter for $toAutomationAddOnId 
     * @return int|null
     */
    public function getToAutomationAddOnId(): ?int 
	{
        return $this->toAutomationAddOnId;
    }

    /**
     * Setter for $toAutomationAddOnId 
     * @return self
     */
    public function setToAutomationAddOnId(?int $toAutomationAddOnId): self
	{
        $this->toAutomationAddOnId = $toAutomationAddOnId;
        return $this;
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
     * Setter for $x 
     * @return self
     */
    public function setX(int $x): self
	{
        $this->x = $x;
        return $this;
    }

    /**
     * Getter for $y 
     * @return int
     */
    public function getY(): int 
	{
        return $this->y;
    }

    /**
     * Setter for $y 
     * @return self
     */
    public function setY(int $y): self
	{
        $this->y = $y;
        return $this;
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
     * Setter for $key 
     * @return self
     */
    public function setKey(string|null $key): self
	{
        $this->key = $key;
        return $this;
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
     * Setter for $label 
     * @return self
     */
    public function setLabel(string $label): self
	{
        $this->label = $label;
        return $this;
    }
}

