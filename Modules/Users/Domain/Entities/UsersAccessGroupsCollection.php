<?php

namespace Modules\Users\Domain\Entities;

use App\Core\Contracts\UserGroup\Entities\UserGroupCollectionInterface;
use Illuminate\Support\Collection;

/**
 * Class UsersAccessGroupsCollection
 * @package Modules\Users
 */
class UsersAccessGroupsCollection extends Collection implements UserGroupCollectionInterface
{
}
