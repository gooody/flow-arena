<?php

namespace App\Infrastructure\AutomationAddOn\Contracts;

use App\Core\Models\AutomationAddOn;
use App\Core\Contracts\AutomationAddOn\Entities\AutomationAddOnEntityInterface;
use App\Core\Contracts\AutomationAddOn\Entities\AutomationAddOnCollectionInterface;

/**
 * Infrastructure contract for accessing AutomationAddOn data.
 *
 * Defines methods for retrieving and persisting AutomationAddOn relations
 * from the data source (e.g. database, external API).
 *
 * Implemented by repositories.
 */
interface AutomationAddOnInterface 
{
//    function list(string $resultClass) : AutomationAddOnCollectionInterface;
//
//    function load(int $id, string $resultClass) : AutomationAddOnEntityInterface;

    function save(AutomationAddOnEntityInterface $automationAddOnEntity) : void;
    function deleteAddon(int $automationId, int $automationAddonId) : void;

    public function changePosition(AutomationAddOnEntityInterface $automationAddOnEntity):void;


}
