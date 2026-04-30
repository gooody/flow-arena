<?php

namespace App\Infrastructure\AutomationExpansionPoint\Repositories;

use App\Infrastructure\AutomationExpansionPoint\Contracts\AutomationExpansionPointInterface;
use App\Core\Models\Automation;
use App\Core\Models\AutomationExpansionPoint;
use App\Core\Contracts\AutomationExpansionPoint\Entities\AutomationExpansionPointEntityInterface;
use App\Core\Contracts\AutomationExpansionPoint\Entities\AutomationExpansionPointCollectionInterface;

/**
 * Repository implementation for AutomationExpansionPoint data access.
 *
 * Handles interaction with the persistence layer (e.g. Eloquent models)
 * and returns domain-level entities via factories.
 *
 * Acts as a bridge between infrastructure and domain layers.
 */
class AutomationExpansionPointRepository implements AutomationExpansionPointInterface
{
    function load(int $id, string $entityClass) : AutomationExpansionPointEntityInterface
    {
        return $entityClass::create(
            AutomationExpansionPoint::find($id)
        );
    }

    public function create(AutomationExpansionPointEntityInterface $automationExpansionPointEntity):void
    {
        $expansionPoint = new AutomationExpansionPoint();
        $expansionPoint->automation_id = $automationExpansionPointEntity->getAutomationId();
        $expansionPoint->from_automation_add_on_id = $automationExpansionPointEntity->getFromAutomationAddOnId();
        $expansionPoint->to_automation_add_on_id = $automationExpansionPointEntity->getToAutomationAddOnId();
        $expansionPoint->x = $automationExpansionPointEntity->getX();
        $expansionPoint->y = $automationExpansionPointEntity->getY();
        $expansionPoint->key = $automationExpansionPointEntity->getKey();
        $expansionPoint->label = $automationExpansionPointEntity->getLabel();
        $expansionPoint->save();
        $automationExpansionPointEntity->setId( $expansionPoint->id );
    }

    
    public function deleteExpansionPoint(int $automationId, int $addonId, string|null $key): void
    {
		AutomationExpansionPoint::where(AutomationExpansionPoint::TABLE_FIELD_AUTOMATION_ID, $automationId)
                        ->where(AutomationExpansionPoint::TABLE_FIELD_FROM_AUTOMATION_ADD_ON_ID, $addonId)
                        ->where(AutomationExpansionPoint::TABLE_FIELD_KEY, $key)
                        ->whereNull(AutomationExpansionPoint::TABLE_FIELD_TO_AUTOMATION_ADD_ON_ID)
                        ->delete();        
    }


    public function updateExpansionPoint(int $automationId, int $addonId, string|null $key, $label):void
    {
		AutomationExpansionPoint::where(AutomationExpansionPoint::TABLE_FIELD_AUTOMATION_ID, $automationId)
                        ->where(AutomationExpansionPoint::TABLE_FIELD_FROM_AUTOMATION_ADD_ON_ID, $addonId)
                        ->where(AutomationExpansionPoint::TABLE_FIELD_KEY, $key)
                        ->update([
                            AutomationExpansionPoint::TABLE_FIELD_LABEL => $label
                        ]); 
    }


    public function setTo(AutomationExpansionPointEntityInterface $automationExpansionPointEntity):void
    {
        AutomationExpansionPoint::where(AutomationExpansionPoint::TABLE_FIELD_ID, $automationExpansionPointEntity->getId())
                    ->update(
                        [
                            AutomationExpansionPoint::TABLE_FIELD_TO_AUTOMATION_ADD_ON_ID => $automationExpansionPointEntity->getToAutomationAddOnId()
                        ]
                    );
    }

    public function changePosition(AutomationExpansionPointEntityInterface $automationExpansionPointEntity):void
    {
        $automation = Automation::where(Automation::TABLE_FIELD_USER_ID, $automationExpansionPointEntity->getUserId())
                ->where(Automation::TABLE_FIELD_ID, $automationExpansionPointEntity->getAutomationId())
                ->first();    
        
        $automation->automationExpansionPoint()
                ->where(AutomationExpansionPoint::TABLE_FIELD_ID, $automationExpansionPointEntity->getAutomationExpansionPointId())
                ->update([
                    'x' => $automationExpansionPointEntity->getX(),
                    'y' => $automationExpansionPointEntity->getY(),
                ]);   
    }

}
