<?php

namespace Modules\Users\Domain\Factories;
use App\Core\Contracts\UserGroupMembership\Factories\UserGroupMembershipEntityFactoryInterface;
use Modules\Users\Domain\Entities\UsersLoadGroupMembershipEntity;

/**
 * Class UsersLoadGroupMembershipEntityFactory
 * @package Modules\Users
 */
class UsersLoadGroupMembershipEntityFactory implements UserGroupMembershipEntityFactoryInterface
{
    /**
     * @param $entity
     * @return UsersLoadGroupMembershipEntity
     */
    static function create($entity): UsersLoadGroupMembershipEntity
    {
        return new UsersLoadGroupMembershipEntity(
            $entity->user_group_id,
         );
    }
}

