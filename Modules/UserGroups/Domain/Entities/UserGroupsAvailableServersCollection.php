<?php

namespace Modules\UserGroups\Domain\Entities;
use App\Core\Contracts\Server\Entities\ServerCollectionInterface;
use Illuminate\Support\Collection;

/**
 * Class UserGroupsAvailableServersCollection
 * @package Modules\UserGroups
 */
class UserGroupsAvailableServersCollection extends Collection implements ServerCollectionInterface
{

}
