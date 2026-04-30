<?php

namespace Modules\UserGroups\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;
use function array_map;

/**
 * Class UserGroupsCreateDTO
 * @package Modules\UserGroups
 * @property string $title
 * @property bool|int $active
 * @property string[] $permissions
 * @property int[] $availableAddOns
 */
class UserGroupsCreateDTO extends AbstractDTO
{
    public function __construct(
        private string $title,
        private bool|int $active,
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
     * @return bool|int
     */
    public function getActive(): bool|int
    {
        return $this->active;
    }

    /**
     * Getter for $permissions 
     * @return string[]
     */
    public function getPermissions(): array
    {
        return $this->permissions;
    }

    /**
     * Getter for $availableAddOns 
     * @return int[]
     */
    public function getAvailableAddOns(): array
    {
        return $this->availableAddOns;
    }
}
