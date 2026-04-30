<?php

namespace Modules\Users\Domain\Factories;
use App\Core\Contracts\User\Factories\UserEntityFactoryInterface;
use Modules\Users\Domain\Entities\UsersLoadEntity;
use Modules\Users\Domain\Factories\UsersLoadGroupMembershipCollectionFactory;
use Modules\Users\Domain\Factories\UsersLoadAutomationsCollectionFactory;

/**
 * Class UsersLoadEntityFactory
 * @package Modules\Users
 */
class UsersLoadEntityFactory implements UserEntityFactoryInterface
{
    /**
     * @property  $entity
     * @return UsersLoadEntity
     */
    static function create($entity): UsersLoadEntity
    {
        return new UsersLoadEntity(
            $entity->id,
            $entity->name,
            $entity->last_name,
            $entity->email,
            $entity->active,
            $entity->created_at,
            UsersLoadGroupMembershipCollectionFactory::create( $entity->userGroupMembership ),
            UsersLoadAutomationsCollectionFactory::create( $entity->automation )
        );
    }
}

