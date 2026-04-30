<?php

namespace Modules\Logs\Domain\Factories;
use App\Core\Contracts\Log\Factories\LogCollectionFactoryInterface;
use Modules\Logs\Domain\Entities\LogsListCollection;

/**
 * Class LogsListCollectionFactory
 * @package Modules\Logs
 */
class LogsListCollectionFactory implements LogCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return LogsListCollection
     */
    static function create(iterable $collection): LogsListCollection
    {
        return new LogsListCollection( 
            $collection->map(
                [LogsListEntityFactory::class, 'create'],
            ) 
        );
    }
}
