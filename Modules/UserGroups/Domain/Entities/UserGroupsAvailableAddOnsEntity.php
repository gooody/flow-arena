<?php

namespace Modules\UserGroups\Domain\Entities;
use App\Core\Contracts\AddOn\Entities\AddOnEntityInterface;

/**
 * Class UserGroupsAvailableAddOnsEntity
 * @package Modules\UserGroups
 * @property  int $id
 * @property  string $title
 */
class UserGroupsAvailableAddOnsEntity implements AddOnEntityInterface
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
