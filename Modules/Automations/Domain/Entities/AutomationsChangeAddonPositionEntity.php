<?php

namespace Modules\Automations\Domain\Entities;
use App\Core\Contracts\AutomationAddOn\Entities\AutomationAddOnEntityInterface;

/**
 * Class AutomationsChangeAddonPositionEntity
 * @package Modules\Automations
 * @property  int $userId
 * @property  int $automationId
 * @property  int $automationAddOnId
 * @property  int $x
 * @property  int $y
 */
class AutomationsChangeAddonPositionEntity implements AutomationAddOnEntityInterface
{
    function __construct(
        private int $userId,
        private int $automationId,
        private int $automationAddOnId,
        private int $x,
        private int $y
    )
    { }

    /**
     * Getter for $userId 
     * @return int
     */
    public function getUserId(): int 
	{
        return $this->userId;
    }

    /**
     * Setter for $userId 
     * @return self
     */
    public function setUserId(int $userId): self
	{
        $this->userId = $userId;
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
     * Getter for $automationAddOnId 
     * @return int
     */
    public function getAutomationAddOnId(): int 
	{
        return $this->automationAddOnId;
    }

    /**
     * Setter for $automationAddOnId 
     * @return self
     */
    public function setAutomationAddOnId(int $automationAddOnId): self
	{
        $this->automationAddOnId = $automationAddOnId;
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

