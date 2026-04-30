<?php

namespace App\Infrastructure\Automation\Contracts;

use App\Core\Models\Automation;
use App\Core\Contracts\Automation\Entities\AutomationEntityInterface;
use App\Core\Contracts\Automation\Entities\AutomationCollectionInterface;

/**
 * Infrastructure contract for accessing Automation data.
 *
 * Defines methods for retrieving and persisting Automation relations
 * from the data source (e.g. database, external API).
 *
 * Implemented by repositories.
 */
interface AutomationInterface 
{
//    function list(string $resultClass) : AutomationCollectionInterface;

    public function isTableExists() : bool;

    public function create(AutomationEntityInterface $entityClass) : void;
    public function load(int $id, string $resultClass) : AutomationEntityInterface;
    public function save(AutomationEntityInterface $entityClass) : void;
    public function updateInitialAutomationAddOnId(AutomationEntityInterface $entityClass) : void;
    public function getUserAutomations(string $collectionClass): AutomationCollectionInterface;
    
    public function getUserAutomation(int $automationId, string $entityClass): AutomationEntityInterface;
    public function findByAlias(string $addonAlias, string $collectionClass): AutomationCollectionInterface;

}
