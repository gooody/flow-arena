<?php

namespace Modules\UserGroups\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;

/**
 * Class UserGroupsSaveDTO
 * @package Modules\UserGroups
 * @property string $title
 * @property bool $active
 * @property array $allowedServers
 * @property array $permissions
 * @property array $availableAddOns
 */
class UserGroupsSaveDTO extends AbstractDTO
{
    public function __construct(
        private string $title,
        private bool $active,
        private array $allowedServers,
        private array $permissions,
        private array $availableAddOns
    )
    { }

    /**
     * Getter for $title 
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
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
     * Getter for $allowedServers 
     * @return array
     */
    public function getAllowedServers(): array
    {
        return $this->allowedServers;
    }

    /**
     * Getter for $permissions 
     * @return array
     */
    public function getPermissions(): array
    {
        return $this->permissions;
    }

    /**
     * Getter for $availableAddOns 
     * @return array
     */
    public function getAvailableAddOns(): array
    {
        return $this->availableAddOns;
    }
}
