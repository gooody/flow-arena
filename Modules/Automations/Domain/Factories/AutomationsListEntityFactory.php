<?php

namespace Modules\Automations\Domain\Factories;
use App\Core\Contracts\Automation\Factories\AutomationEntityFactoryInterface;
use Modules\Automations\Domain\Entities\AutomationsListEntity;

/**
 * Class AutomationsListEntityFactory
 * @package Modules\Automations
 */
class AutomationsListEntityFactory implements AutomationEntityFactoryInterface
{
    /**
     * @param $entity
     * @return AutomationsListEntity
     */
    static function create($entity): AutomationsListEntity
    {
        return new AutomationsListEntity(
            $entity->id,
            $entity->title,
            $entity->status,
            $entity->add_on_alias
        );
    }
}
