<?php

namespace App\Infrastructure\AutomationAddOn\Repositories;

use App\Infrastructure\AutomationAddOn\Contracts\AutomationAddOnInterface;
use App\Core\Models\Automation;
use App\Core\Models\AutomationAddOn;
use App\Core\Contracts\AutomationAddOn\Entities\AutomationAddOnEntityInterface;
use App\Core\Contracts\AutomationAddOn\Entities\AutomationAddOnCollectionInterface;

/**
 * Repository implementation for AutomationAddOn data access.
 *
 * Handles interaction with the persistence layer (e.g. Eloquent models)
 * and returns domain-level entities via factories.
 *
 * Acts as a bridge between infrastructure and domain layers.
 */
class AutomationAddOnRepository implements AutomationAddOnInterface
{
    public function save(AutomationAddOnEntityInterface $automationAddOnEntity) : void
    {
        $automationAddOn = new AutomationAddOn();
        $automationAddOn->automation_id = $automationAddOnEntity->getAutomationId();
        $automationAddOn->add_on_id = $automationAddOnEntity->getAddOnId();
        $automationAddOn->alias = $automationAddOnEntity->getAlias();
        $automationAddOn->x = $automationAddOnEntity->getX();
        $automationAddOn->y = $automationAddOnEntity->getY();
        $automationAddOn->save();
        $automationAddOnEntity->setId($automationAddOn->id);
    }

    public function deleteAddon(int $automationId, int $automationAddonId) : void
    {
        AutomationAddOn::where(AutomationAddOn::TABLE_FIELD_AUTOMATION_ID, $automationId)
                ->where(AutomationAddOn::TABLE_FIELD_ID, $automationAddonId)
                ->delete();
    }

    public function changePosition(AutomationAddOnEntityInterface $automationAddOnEntity):void
    {
        $automation = Automation::where(Automation::TABLE_FIELD_USER_ID, $automationAddOnEntity->getUserId())
                ->where(Automation::TABLE_FIELD_ID, $automationAddOnEntity->getAutomationId())
                ->first();    
        
        $automation->automationAddOn()
                ->where(AutomationAddOn::TABLE_FIELD_ID, $automationAddOnEntity->getAutomationAddOnId())
                ->update([
                    'x' => $automationAddOnEntity->getX(),
                    'y' => $automationAddOnEntity->getY(),
                ]);    
    }
}
