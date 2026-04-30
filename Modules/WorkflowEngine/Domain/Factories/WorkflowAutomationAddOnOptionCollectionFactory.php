<?php

namespace Modules\WorkflowEngine\Domain\Factories;
use App\Core\Contracts\AutomationAddOnOption\Factories\AutomationAddOnOptionCollectionFactoryInterface;
use Modules\WorkflowEngine\Domain\Entities\WorkflowAutomationAddOnOptionCollection;

/**
 * Class WorkflowAutomationAddOnOptionCollectionFactory
 * @package Modules\WorkflowEngine
 */
class WorkflowAutomationAddOnOptionCollectionFactory implements AutomationAddOnOptionCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return WorkflowAutomationAddOnOptionCollection
     */
    static function create(iterable $collection): WorkflowAutomationAddOnOptionCollection
    {
        return new WorkflowAutomationAddOnOptionCollection( 
            $collection->map(
                [WorkflowAutomationAddOnOptionEntityFactory::class, 'create'],
            ) 
        );
    }
}
