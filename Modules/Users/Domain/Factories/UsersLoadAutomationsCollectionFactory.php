<?php

namespace Modules\Users\Domain\Factories;

use App\Core\Contracts\Automation\Factories\AutomationCollectionFactoryInterface;
use Modules\Users\Domain\Entities\UsersLoadAutomationsCollection;

/**
 * Class UsersLoadAutomationsCollectionFactory
 * @package Modules\Users
 */
class UsersLoadAutomationsCollectionFactory implements AutomationCollectionFactoryInterface
{
    /**
     * @param iterable $collection Raw dataset (e.g. array, collection, query result)
     * @return UsersLoadAutomationsCollection
     */
    static function create(iterable $collection): UsersLoadAutomationsCollection
    {
        return new UsersLoadAutomationsCollection(
            $collection->map(
                [UsersLoadAutomationsEntityFactory::class, 'create'],
            )
        );
    }
}
