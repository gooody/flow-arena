<?php

namespace Modules\UserGroups\Domain\Entities;
use App\Core\Contracts\UserGroup\Entities\UserGroupEntityInterface;

/**
 * Class UserGroupsListEntity
 * @package Modules\UserGroups
 * @property  int $id
 * @property  string $title
 */
class UserGroupsListEntity implements UserGroupEntityInterface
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
