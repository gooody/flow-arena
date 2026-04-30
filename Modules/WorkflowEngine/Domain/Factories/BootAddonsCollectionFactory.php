<?php

namespace Modules\WorkflowEngine\Domain\Factories;
use App\Core\Contracts\Automation\Factories\AutomationCollectionFactoryInterface;
use Modules\WorkflowEngine\Domain\Entities\BootAddonsCollection;

/**
 * Class BootAddonsCollectionFactory
 * @package Modules\WorkflowEngine
 */
class BootAddonsCollectionFactory implements AutomationCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return BootAddonsCollection
     */
    static function create(iterable $collection): BootAddonsCollection
    {
        return new BootAddonsCollection( 
            $collection->map(
                [BootAddonsEntityFactory::class, 'create'],
            ) 
        );
    }
}
