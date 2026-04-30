<?php

namespace Modules\Users\Domain\Factories;
use App\Core\Contracts\Automation\Factories\AutomationEntityFactoryInterface;
use Modules\Users\Domain\Entities\UsersLoadAutomationsEntity;

/**
 * Class UsersLoadAutomationsEntityFactory
 * @package Modules\Users
 */
class UsersLoadAutomationsEntityFactory implements AutomationEntityFactoryInterface
{
    /**
     * @param $entity
     * @return UsersLoadAutomationsEntity
     */
    static function create($entity): UsersLoadAutomationsEntity
    {
        return new UsersLoadAutomationsEntity(
            $entity->id,
            $entity->title,
        );
    }
}

