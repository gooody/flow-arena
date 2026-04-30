<?php

namespace App\Infrastructure\Automation\Repositories;

use App\Infrastructure\Automation\Contracts\AutomationInterface;
use App\Core\Models\Automation;
use Illuminate\Support\Facades\Schema;
use App\Core\Contracts\Automation\Entities\AutomationEntityInterface;
use App\Core\Contracts\Automation\Entities\AutomationCollectionInterface;
use Illuminate\Support\Facades\Auth;
use App\Core\Enums\AutomationStatus;

/**
 * Repository implementation for Automation data access.
 *
 * Handles interaction with the persistence layer (e.g. Eloquent models)
 * and returns domain-level entities via factories.
 *
 * Acts as a bridge between infrastructure and domain layers.
 */
class AutomationRepository implements AutomationInterface
{
    public function isTableExists() : bool
    {
        return Schema::hasTable(Automation::TABLE_NAME);
    }

    public function create(AutomationEntityInterface $entityClass) : void
    {
        $automation = new Automation();
        $automation->user_id = $entityClass->getUserId();
        $automation->title = $entityClass->getTitle();
        
        if (is_null($entityClass->getStatus())) {
            $entityClass->setStatus(AutomationStatus::AUTOMATION_STATUS_DEVMODE->value);
        }
        $automation->status = $entityClass->getStatus();
        $automation->add_on_alias = $entityClass->getAddOnAlias();
        $automation->save();
        $entityClass->setId( $automation->id );
    }


    public function load(int $id, string $entityClass) : AutomationEntityInterface
    {
        return $entityClass::create(
            Automation::find($id)
        );
    }

    public function save(AutomationEntityInterface $automationEntity) : void
    {
        Automation::where( Automation::TABLE_FIELD_ID, $automationEntity->getId() )
            ->update([
                Automation::TABLE_FIELD_STATUS => $automationEntity->getStatus(),
                Automation::TABLE_FIELD_TITLE => $automationEntity->getTitle(),
            ]);
    }


    public function updateInitialAutomationAddOnId(AutomationEntityInterface $automationEntity) : void
    {
        Automation::where( Automation::TABLE_FIELD_ID, $automationEntity->getId() )
            ->update([
                Automation::TABLE_FIELD_INITIAL_AUTOMATION_ADD_ON_ID => $automationEntity->getInitialAutomationAddOnId(),
            ]);
    }

    public function getUserAutomations(string $collectionClass): AutomationCollectionInterface
    {
        // TODO:: add modification to work with administrator rights
		$isAdmit = false;   // TODO:: this functionality

        $records = $isAdmit
                    ? Automation::all()
                    : Auth::user()->automation;

        return $collectionClass::create( $records );
    }

    public function getUserAutomation(int $automationId, string $entityClass): AutomationEntityInterface
    {
        // TODO:: add modification to work with administrator rights        
        $userId = Auth::id();
        $result = Automation::where(Automation::TABLE_FIELD_USER_ID, $userId)
                ->where(Automation::TABLE_FIELD_ID, $automationId)
                ->first();

        return $entityClass::create( $result );
    }



    public function findByAlias(string $addonAlias, string $collectionClass): AutomationCollectionInterface
    {
        $records = Automation::where(Automation::TABLE_FIELD_ADD_ON_ALIAS, $addonAlias)
            ->get();

        return $collectionClass::create( $records );                    
    }
}
