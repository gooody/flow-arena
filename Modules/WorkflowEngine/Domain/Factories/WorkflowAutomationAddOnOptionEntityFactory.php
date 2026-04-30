<?php

namespace Modules\WorkflowEngine\Domain\Factories;
use App\Core\Contracts\AutomationAddOnOption\Factories\AutomationAddOnOptionEntityFactoryInterface;
use Modules\WorkflowEngine\Domain\Entities\WorkflowAutomationAddOnOptionEntity;

/**
 * Class WorkflowAutomationAddOnOptionEntityFactory
 * @package Modules\WorkflowEngine
 */
class WorkflowAutomationAddOnOptionEntityFactory implements AutomationAddOnOptionEntityFactoryInterface
{
    /**
     * @property  $entity
     * @return WorkflowAutomationAddOnOptionEntity
     */
    static function create($entity): WorkflowAutomationAddOnOptionEntity
    {
        return new WorkflowAutomationAddOnOptionEntity(
            $entity->option,
            $entity->value
         );
    }
}

