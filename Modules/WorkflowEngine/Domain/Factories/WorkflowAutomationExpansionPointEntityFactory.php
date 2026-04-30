<?php

namespace Modules\WorkflowEngine\Domain\Factories;
use App\Core\Contracts\AutomationExpansionPoint\Factories\AutomationExpansionPointEntityFactoryInterface;
use Modules\WorkflowEngine\Domain\Entities\WorkflowAutomationExpansionPointEntity;

/**
 * Class WorkflowAutomationExpansionPointEntityFactory
 * @package Modules\WorkflowEngine
 */
class WorkflowAutomationExpansionPointEntityFactory implements AutomationExpansionPointEntityFactoryInterface
{
    /**
     * Creates a WorkflowAutomationExpansionPointEntity from raw or core-level data.
     * @property  $entity
     * @return WorkflowAutomationExpansionPointEntity
     */
    static function create($entity): WorkflowAutomationExpansionPointEntity
    {
        return new WorkflowAutomationExpansionPointEntity(
            $entity->from_automation_add_on_id,
            $entity->to_automation_add_on_id,
            $entity->key
        );
    }
}

