<?php

namespace Modules\Users\Domain\Entities;
use App\Core\Contracts\User\Entities\UserEntityInterface;

/**
 * Class UsersListEntity
 * @package Modules\Users
 * @property  int $id
 * @property  string $name
 * @property  string $lastName
 * @property  string $email
 */
class UsersListEntity implements UserEntityInterface
{
    function __construct(
        private int $id,
        private string $name,
        private string $lastName,
        private string $email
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
}

