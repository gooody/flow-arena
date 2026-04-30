<?php

namespace Modules\Users\Domain\Entities;

use App\Core\Contracts\Automation\Entities\AutomationEntityInterface;

/**
 * Class UsersLoadAutomationsEntity
 * @package Modules\Users
 * @property int $id
 * @property string $title
 */
class UsersLoadAutomationsEntity implements AutomationEntityInterface
{
    function __construct(
        private int $id,
        private string $title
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
}
