<?php

namespace Modules\Automations\Domain\Entities;
use App\Core\Contracts\AutomationAddOn\Entities\AutomationAddOnEntityInterface;

/**
 * Class AutomationsCreateAutomationAddOnEntity
 * @package Modules\Automations
 * @property  int $automationId
 * @property  int $addOnId
 * @property  string $alias
 * @property  int $x
 * @property  int $y
 */
class AutomationsCreateAutomationAddOnEntity implements AutomationAddOnEntityInterface
{
    private $id;
    
    function __construct(
        private int $automationId,
        private int $addOnId,
        private string $alias,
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
     * Setter for $id 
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
     * Getter for $addOnId 
     * @return int
     */
    public function getAddOnId(): int 
	{
        return $this->addOnId;
    }

    /**
     * Setter for $addOnId 
     * @return self
     */
    public function setAddOnId(int $addOnId): self
	{
        $this->addOnId = $addOnId;
        return $this;
    }

    /**
     * Getter for $alias 
     * @return string
     */
    public function getAlias(): string 
	{
        return $this->alias;
    }

    /**
     * Setter for $alias 
     * @return self
     */
    public function setAlias(string $alias): self
	{
        $this->alias = $alias;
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
}

