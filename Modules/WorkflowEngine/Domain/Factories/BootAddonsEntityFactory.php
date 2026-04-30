<?php

namespace Modules\WorkflowEngine\Domain\Factories;
use App\Core\Contracts\Automation\Factories\AutomationEntityFactoryInterface;
use Modules\WorkflowEngine\Domain\Entities\BootAddonsEntity;

/**
 * Class BootAddonsEntityFactory
 * @package Modules\WorkflowEngine
 */
class BootAddonsEntityFactory implements AutomationEntityFactoryInterface
{
    /**
     * @property  $entity
     * @return BootAddonsEntity
     */
    static function create($entity): BootAddonsEntity
    {
        $automationInitialAddOnOption = [];
        foreach($entity->automationInitialAddOnOption AS $option) {
            $automationInitialAddOnOption[$option->option] = $option->value;
        }

        return new BootAddonsEntity(
            $entity->id,
            $entity->title,
            $entity->uniqid,
            $entity->status,
            $entity->add_on_alias,
            $automationInitialAddOnOption 
         );
    }
}

