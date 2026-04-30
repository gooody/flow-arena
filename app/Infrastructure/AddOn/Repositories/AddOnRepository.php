<?php

namespace App\Infrastructure\AddOn\Repositories;

use App\Infrastructure\AddOn\Contracts\AddOnInterface;
use App\Core\Models\AddOn;
use App\Core\Contracts\AddOn\Entities\AddOnEntityInterface;
use App\Core\Contracts\AddOn\Entities\AddOnCollectionInterface;
use App\Core\Enums\AddOnStatus;

/**
 * Repository implementation for AddOn data access.
 *
 * Handles interaction with the persistence layer (e.g. Eloquent models)
 * and returns domain-level entities via factories.
 *
 * Acts as a bridge between infrastructure and domain layers.
 */
class AddOnRepository implements AddOnInterface
{
    function load(int $id, string $entityClass) : AddOnEntityInterface
    {
        return $entityClass::create(
            AddOn::find($id)
        );
    }

    function list(string $collectionClass) : AddOnCollectionInterface
    {
        return $collectionClass::create(
            AddOn::all()
        );
    }

    public function save(AddOnEntityInterface $addOnEntity): void 
    {
        $addOn = $addOnEntity->getId() 
                    ? AddOn::find($addOnEntity->getId())
                    : new AddOn();

        $addOn->version = $addOnEntity->getVersion();
        $addOn->status = $addOnEntity->getStatus();
        $addOn->alias = $addOnEntity->getAlias();
        $addOn->block_type = $addOnEntity->getBlockType();
        $addOn->title = $addOnEntity->getTitle();
        $addOn->description = $addOnEntity->getDescription();
        $addOn->language = $addOnEntity->getLanguage();
        $addOn->save();
    }


    public function getAddOns(string $collectionClass): AddOnCollectionInterface
    {
		$records = AddOn::orderByRaw("FIELD(".AddOn::TABLE_FIELD_STATUS.", ".
                    implode(',', [
                        AddOnStatus::ADDON_STATUS_ENABLED->value,
                        AddOnStatus::ADDON_STATUS_DISABLED->value,
                        AddOnStatus::ADDON_STATUS_REMOVED->value,
                    ]) .")")
                    ->orderBy(AddOn::TABLE_FIELD_TITLE)
                    ->get();

        return $collectionClass::create( $records );
    }

    public function getAvailableUserAddOnList(int $userId, string $collectionClass): AddOnCollectionInterface
    {
        // todo: add filter and admin rights by $userId

		$records = AddOn::where(
                            AddOn::TABLE_FIELD_STATUS, 
                            AddOnStatus::ADDON_STATUS_ENABLED->value
                        )
                        ->get();
                        
        return $collectionClass::create( $records );
    }    

    public function getAvailableAddOns(string $collectionClass): AddOnCollectionInterface
    {
        $records = AddOn::where(AddOn::TABLE_FIELD_STATUS, AddOnStatus::ADDON_STATUS_ENABLED->value)
                        ->get();
        return $collectionClass::create( $records );
    }


    public function changeStatus(int $id, int $status): void
    {
		$addOn = AddOn::find($id);
        $addOn->status = $status; 
        $addOn->save();
    }

}
