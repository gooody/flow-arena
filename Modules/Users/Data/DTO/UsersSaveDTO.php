<?php
namespace Modules\Users\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;

/**
 * Class UsersSaveDTO
 * @package Modules\Users
 * @property string $name
 * @property string $lastName
 * @property bool $active
 * @property string $password
 */
class UsersSaveDTO extends AbstractDTO
{
    public function __construct(
        private string $name,
        private string $lastName,
        private bool $active,
        private string|null $password,
        private array $accessGroups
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
     * Getter for $active
     * @return bool
     */
    public function getActive(): bool
    {
        return $this->active;
    }

    /**
     * Сhecks if $password is not empty
     * @return bool
     */
    public function isPassword():bool
	{
        return !!$this->password;
    }

    /**
     * Getter for $password
     * @return string
     */
    public function getPassword(): string|null
    {
        return $this->password;
    }

    /**
     * Getter for $accessGroups 
     * @return string[]
     */
    public function getAccessGroups(): array
    {
        return $this->accessGroups;
    }
}
