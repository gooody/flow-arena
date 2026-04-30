<?php

namespace Modules\Automations\Domain\Entities;
use App\Core\Contracts\AutomationAddOn\Entities\AutomationAddOnEntityInterface;

/**
 * Class AutomationsLoadAutomationAddOnEntity
 * @package Modules\Automations
 * @property  int $id
 * @property  string $alias
 * @property  int $x
 * @property  int $y
 * @property  mixed $automationAddOnOption
 * 
 */
class AutomationsLoadAutomationAddOnEntity implements AutomationAddOnEntityInterface
{
    function __construct(
        private int $id,
        private string $alias,
        private int $x,
        private int $y,
        private mixed $automationAddOnOption      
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
     * Getter for $alias 
     * @return string
     */
    public function getAlias(): string 
	{
        return $this->alias;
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

    /**
     * Getter for $automationAddOnOption 
     * @return mixed
     */
    public function getAutomationAddOnOption(): mixed 
	{
        return $this->automationAddOnOption;
    }
}

