<?php

namespace Modules\UserGroups\Domain\Entities;
use App\Core\Contracts\UserGroup\Entities\UserGroupCollectionInterface;
use Illuminate\Support\Collection;

/**
 * Class UserGroupsListCollection
 * @package Modules\UserGroups
 */
class UserGroupsListCollection extends Collection implements UserGroupCollectionInterface
{

}
