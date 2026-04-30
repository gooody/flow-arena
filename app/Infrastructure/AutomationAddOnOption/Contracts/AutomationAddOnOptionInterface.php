<?php

namespace App\Infrastructure\AutomationAddOnOption\Contracts;

use App\Core\Models\AutomationAddOnOption;
use App\Core\Contracts\AutomationAddOnOption\Entities\AutomationAddOnOptionEntityInterface;
use App\Core\Contracts\AutomationAddOnOption\Entities\AutomationAddOnOptionCollectionInterface;

/**
 * Infrastructure contract for accessing AutomationAddOnOption data.
 *
 * Defines methods for retrieving and persisting AutomationAddOnOption relations
 * from the data source (e.g. database, external API).
 *
 * Implemented by repositories.
 */
interface AutomationAddOnOptionInterface 
{
//    function list(string $resultClass) : AutomationAddOnOptionCollectionInterface;
//
//    function load(int $id, string $resultClass) : AutomationAddOnOptionEntityInterface;

    public function deleteAddonFormField(int $automationId, int $addonId, string $option) : void;

    public function addOrChange(AutomationAddOnOptionEntityInterface $automationAddOnOptionEntity) : void;

}
