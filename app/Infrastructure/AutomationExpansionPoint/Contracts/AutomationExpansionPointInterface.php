<?php

namespace App\Infrastructure\AutomationExpansionPoint\Contracts;

use App\Core\Models\AutomationExpansionPoint;
use App\Core\Contracts\AutomationExpansionPoint\Entities\AutomationExpansionPointEntityInterface;
use App\Core\Contracts\AutomationExpansionPoint\Entities\AutomationExpansionPointCollectionInterface;

/**
 * Infrastructure contract for accessing AutomationExpansionPoint data.
 *
 * Defines methods for retrieving and persisting AutomationExpansionPoint relations
 * from the data source (e.g. database, external API).
 *
 * Implemented by repositories.
 */
interface AutomationExpansionPointInterface 
{
    public function load(int $id, string $resultClass) : AutomationExpansionPointEntityInterface;

    public function create(AutomationExpansionPointEntityInterface $automationExpansionPointEntity):void;

    public function updateExpansionPoint(int $automationId, int $addonId, string|null $key, $label):void;

    public function deleteExpansionPoint(int $automationId, int $addonId, string|null $key): void;

    public function setTo(AutomationExpansionPointEntityInterface $automationExpansionPointEntity):void;
    
    public function changePosition(AutomationExpansionPointEntityInterface $automationExpansionPointEntity):void;
}
