<?php

namespace Modules\UserGroups\Domain\Entities;
use App\Core\Contracts\UserGroup\Entities\UserGroupEntityInterface;

/**
 * Class UserGroupsSaveEntity
 * @package Modules\UserGroups
 * @property  int $id
 * @property  bool $active
 * @property  string $title
 */
class UserGroupsSaveEntity implements UserGroupEntityInterface
{
    function __construct(
        private int $id,
        private bool $active,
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
}

