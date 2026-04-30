<?php

namespace Modules\Profile\Domain\Entities;
use App\Core\Contracts\User\Entities\UserEntityInterface;

/**
 * Class ProfileSaveEntity
 * @package Modules\Profile
 * @property  int $id
 * @property  string $name
 * @property  string $lastName
 * @property  string $email
 * @property  string|null $password
 */
class ProfileSaveEntity implements UserEntityInterface
{
    function __construct(
        private int $id,
        private string $name,
        private string $lastName,
        private string $email,
        private ?string $password = null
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
     * Setter for $id 
     * @return self
     */
    public function setId(int $id): self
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
     * Getter for $password 
     * @return string|null
     */
    public function getPassword(): ?string 
	{
        return $this->password;
    }

    /**
     * Setter for $password 
     * @return self
     */
    public function setPassword(?string $password): self
	{
        $this->password = $password;
        return $this;
    }
}

