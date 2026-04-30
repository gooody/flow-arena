<?php

namespace Modules\WorkflowEngine\Domain\Factories;
use App\Core\Contracts\AutomationAddOn\Factories\AutomationAddOnCollectionFactoryInterface;
use Modules\WorkflowEngine\Domain\Entities\WorkflowAutomationAddOnCollection;

/**
 * Class WorkflowAutomationAddOnCollectionFactory
 * @package Modules\WorkflowEngine
 */
class WorkflowAutomationAddOnCollectionFactory implements AutomationAddOnCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return WorkflowAutomationAddOnCollection
     */
    static function create(iterable $collection): WorkflowAutomationAddOnCollection
    {
        return new WorkflowAutomationAddOnCollection( 
            $collection->map(
                [WorkflowAutomationAddOnEntityFactory::class, 'create'],
            ) 
        );
    }
}
