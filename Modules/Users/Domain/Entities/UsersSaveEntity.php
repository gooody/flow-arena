<?php

namespace Modules\Users\Domain\Entities;
use App\Core\Contracts\User\Entities\UserEntityInterface;

/**
 * Class UsersSaveEntity
 * @package Modules\Users
 * @property int $id
 * @property string $name
 * @property string $lastName
 * @property string $active
 * @property string $password
 */
class UsersSaveEntity implements UserEntityInterface
{
    function __construct(
        private int $id,
        private string $name,
        private string $lastName,
        private string $active,
        private string $password
    )
    {}

    /**
     * Getter for $name 
     * @return int
     */
    public function getId(): int 
	{
        return $this->id;
    }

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
     * Getter for $name 
     * @return string
     */
    public function getName(): string 
	{
        return $this->name;
    }

    /**
     * Setter for $name 
     * @return self
     */
    public function setName(string $name): self
	{
        $this->name = $name;
        return $this;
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
     * Setter for $lastName 
     * @return self
     */
    public function setLastName(string $lastName): self
	{
        $this->lastName = $lastName;
        return $this;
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
     * Setter for $email 
     * @return self
     */
    public function setEmail(string $email): self
	{
        $this->email = $email;
        return $this;
    }

    /**
     * Getter for $active 
     * @return string
     */
    public function getActive(): string 
	{
        return $this->active;
    }

    /**
     * Setter for $active 
     * @return self
     */
    public function setActive(string $active): self
	{
        $this->active = $active;
        return $this;
    }

    /**
     * Getter for $password 
     * @return string
     */
    public function getPassword(): string 
	{
        return $this->password;
    }

    /**
     * Setter for $password 
     * @return self
     */
    public function setPassword(string $password): self
	{
        $this->password = $password;
        return $this;
    }
}

