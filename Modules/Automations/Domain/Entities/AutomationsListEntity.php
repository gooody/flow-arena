<?php

namespace Modules\Automations\Domain\Entities;
use App\Core\Contracts\Automation\Entities\AutomationEntityInterface;

/**
 * Class AutomationsListEntity
 * @package Modules\Automations
 * @property  int $id
 * @property  string $title
 * @property  int $status
 * @property  string $addOnAlias
 */
class AutomationsListEntity implements AutomationEntityInterface
{
    function __construct(
        private int $id,
        private string $title,
        private int $status,
        private string $addOnAlias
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
     * Getter for $addOnAlias 
     * @return string
     */
    public function getAddOnAlias(): string 
	{
        return $this->addOnAlias;
    }
}
