<?php

namespace Modules\WorkflowEngine\Domain\Factories;
use App\Core\Contracts\AutomationAddOn\Factories\AutomationAddOnEntityFactoryInterface;
use Modules\WorkflowEngine\Domain\Entities\WorkflowAutomationAddOnEntity;

/**
 * Class WorkflowAutomationAddOnEntityFactory
 * @package Modules\WorkflowEngine
 */
class WorkflowAutomationAddOnEntityFactory implements AutomationAddOnEntityFactoryInterface
{
    /**
     * @property  $entity
     * @return WorkflowAutomationAddOnEntity
     */
    static function create($entity): WorkflowAutomationAddOnEntity
    {
        return new WorkflowAutomationAddOnEntity(
            $entity->id,
            $entity->automation_id,
            $entity->add_on_id,
            $entity->alias,
            WorkflowAutomationAddOnOptionCollectionFactory::create($entity->automationAddOnOption),
         );
    }
}

