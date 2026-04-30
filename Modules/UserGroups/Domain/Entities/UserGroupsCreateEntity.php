<?php

namespace Modules\UserGroups\Domain\Entities;
use App\Core\Contracts\UserGroup\Entities\UserGroupEntityInterface;

/**
 * Class UserGroupsCreateEntity
 * @package Modules\UserGroups
 * @property string $title
 * @property bool $active
 */
class UserGroupsCreateEntity implements UserGroupEntityInterface
{
    private int $id;

    function __construct(
        private string $title,
        private bool $active
    )
    {}

    /**
     * Getter for $id 
     * @return self 
     */
    public function setId($id): self 
	{
        $this->id = $id;
        return $this;
    }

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
     * Setter for $title 
     * @return self
     */
    public function setTitle(string $title): self
	{
        $this->title = $title;
        return $this;
    }

    /**
     * Getter for $active 
     * @return bool
     */
    public function getActive(): bool 
	{
        return $this->active;
    }

    /**
     * Setter for $active 
     * @return self
     */
    public function setActive(bool $active): self
	{
        $this->active = $active;
        return $this;
    }
}

