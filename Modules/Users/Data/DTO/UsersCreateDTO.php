<?php

namespace Modules\Users\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;

/**
 * Class UsersCreateDTO
 * @package Modules\Users
 * @property string $name
 * @property string $lastName
 * @property string $email
 * @property bool $active
 * @property array $accessGroups
 * @property string $password
 */
class UsersCreateDTO extends AbstractDTO
{
    public function __construct(
        private string $name,
        private string $lastName,
        private string $email,
        private bool $active,
        private array $accessGroups,
        private string $password
    )
    { }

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
     * Getter for $accessGroups 
     * @return array
     */
    public function getAccessGroups(): array
    {
        return $this->accessGroups;
    }

    /**
     * Getter for $password 
     * @return string
     */
    public function getPassword(): string {
        return $this->password;
    }
}
