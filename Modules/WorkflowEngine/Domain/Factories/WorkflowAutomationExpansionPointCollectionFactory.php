<?php

namespace Modules\WorkflowEngine\Domain\Factories;
use App\Core\Contracts\AutomationExpansionPoint\Factories\AutomationExpansionPointCollectionFactoryInterface;
use Modules\WorkflowEngine\Domain\Entities\WorkflowAutomationExpansionPointCollection;

/**
 * Class WorkflowAutomationExpansionPointCollectionFactory
 * @package Modules\WorkflowEngine
 */
class WorkflowAutomationExpansionPointCollectionFactory implements AutomationExpansionPointCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return WorkflowAutomationExpansionPointCollection
     */
    static function create(iterable $collection): WorkflowAutomationExpansionPointCollection
    {
        return new WorkflowAutomationExpansionPointCollection( 
            $collection->map(
                [WorkflowAutomationExpansionPointEntityFactory::class, 'create'],
            ) 
        );
    }
}
