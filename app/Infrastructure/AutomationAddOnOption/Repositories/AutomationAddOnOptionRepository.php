<?php

namespace App\Infrastructure\AutomationAddOnOption\Repositories;

use App\Infrastructure\AutomationAddOnOption\Contracts\AutomationAddOnOptionInterface;
use App\Core\Models\AutomationAddOnOption;
use App\Core\Contracts\AutomationAddOnOption\Entities\AutomationAddOnOptionEntityInterface;
use App\Core\Contracts\AutomationAddOnOption\Entities\AutomationAddOnOptionCollectionInterface;

/**
 * Repository implementation for AutomationAddOnOption data access.
 *
 * Handles interaction with the persistence layer (e.g. Eloquent models)
 * and returns domain-level entities via factories.
 *
 * Acts as a bridge between infrastructure and domain layers.
 */
class AutomationAddOnOptionRepository implements AutomationAddOnOptionInterface
{
//    function load(int $id, string $entityClass) : AutomationAddOnOptionEntityInterface
//    {
//        return $entityClass::create(
//            AutomationAddOnOption::find($id)
//        );
//    }
//
//    function list(string $collectionClass) : AutomationAddOnOptionCollectionInterface
//    {
//        return $collectionClass::create(
//            AutomationAddOnOption::all()
//        );
//    }

    public function deleteAddonFormField(int $automationId, int $addonId, string $option) : void
    {
		AutomationAddOnOption::where(AutomationAddOnOption::TABLE_FIELD_AUTOMATION_ID, $automationId)
                ->where(AutomationAddOnOption::TABLE_FIELD_AUTOMATION_ADD_ON_ID, $addonId)
                ->where(AutomationAddOnOption::TABLE_FIELD_OPTION, $option)
                ->delete();
    }

    public function addOrChange(AutomationAddOnOptionEntityInterface $automationAddOnOptionEntity) : void
    {
        AutomationAddOnOption::updateOrCreate(
            [
                AutomationAddOnOption::TABLE_FIELD_AUTOMATION_ID => $automationAddOnOptionEntity->getAutomationId(),
                AutomationAddOnOption::TABLE_FIELD_AUTOMATION_ADD_ON_ID => $automationAddOnOptionEntity->getAddonId(),
                AutomationAddOnOption::TABLE_FIELD_OPTION => $automationAddOnOptionEntity->getOption(),
            ],
            [
                AutomationAddOnOption::TABLE_FIELD_VALUE => $automationAddOnOptionEntity->getValue()
            ] 
        );
    }
}
