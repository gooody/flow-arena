<?php

namespace Modules\Users\Domain\Entities;
use App\Core\Contracts\User\Entities\UserEntityInterface;
use Modules\Users\Domain\Entities\UsersLoadGroupMembershipCollection;
use Modules\Users\Domain\Entities\UsersLoadAutomationsCollection;

/**
 * Class UsersLoadEntity
 * @package Modules\Users
 * @property  int $id
 * @property  string $name
 * @property  string $lastName
 * @property  string $email
 * @property  bool $active
 * @property  string|null $createdAt
 * @property  UsersLoadGroupMembershipCollection $groupMembership
 * @property  UsersLoadAutomationsCollection $automations
 */

class UsersLoadEntity implements UserEntityInterface
{
    function __construct(
        private int $id,
        private string $name,
        private string $lastName,
        private string $email,
        private bool $active,
        private string|null $createdAt,
        private UsersLoadGroupMembershipCollection $groupMembership,
        private UsersLoadAutomationsCollection $automations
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
     * Getter for $name 
     * @return string
     */
    public function getName(): string 
	{
        return $this->name;
    }

    /**
     * Getter for $lastName 
     * @return string
     */
    public function getLastName(): string 
	{
        return $this->lastName;
    }

    /**
     * Getter for $email 
     * @return string
     */
    public function getEmail(): string 
	{
        return $this->email;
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
     * Getter for $createdAt 
     * @return string|null
     */
    public function getCreatedAt(): string|null 
	{
        return $this->createdAt;
    }

    /**
     * Getter for $groupMembership 
     * @return UsersLoadGroupMembershipCollection
     */
    public function getGroupMembership(): UsersLoadGroupMembershipCollection 
	{
        return $this->groupMembership;
    }

    /**
     * Getter for $automations 
     * @return UsersLoadAutomationsCollection
     */
    public function getAutomations(): UsersLoadAutomationsCollection 
	{
        return $this->automations;
    }
}
