<?php

namespace Modules\Users\Domain\Entities;
use App\Core\Contracts\UserGroupMembership\Entities\UserGroupMembershipCollectionInterface;
use Illuminate\Support\Collection;

/**
 * Class UsersLoadGroupMembershipCollection
 * @package Modules\Users
 * 
 */
class UsersLoadGroupMembershipCollection extends Collection implements UserGroupMembershipCollectionInterface
{

}
