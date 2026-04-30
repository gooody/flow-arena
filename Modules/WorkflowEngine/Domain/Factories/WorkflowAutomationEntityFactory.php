<?php

namespace Modules\WorkflowEngine\Domain\Factories;

use App\Core\Contracts\Automation\Factories\AutomationEntityFactoryInterface;
use Modules\WorkflowEngine\Domain\Entities\WorkflowAutomationEntity;

/**
 * Class WorkflowAutomationEntityFactory
 * @package Modules\WorkflowEngine
 */
class WorkflowAutomationEntityFactory implements AutomationEntityFactoryInterface
{
    /**
     * @param $entity
     * @return WorkflowAutomationEntity
     */
    static function create($entity): WorkflowAutomationEntity
    {
        return new WorkflowAutomationEntity(
            $entity->id,
            $entity->title,
            WorkflowAutomationExpansionPointCollectionFactory::create($entity->automationExpansionPoint),
            WorkflowAutomationAddOnCollectionFactory::create($entity->automationAddOn),
            $entity->initial_automation_add_on_id
        );
    }
}
