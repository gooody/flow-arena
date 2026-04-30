<?php
namespace Modules\AddOns\Services\DetectAddons;

use App\Infrastructure\AddOn\Contracts\AddOnInterface;
use Modules\AddOns\Domain\Factories\DetectAddonsCollectionFactory;
use Modules\AddOns\Domain\Entities\DetectAddonsEntity;
use Modules\AddOns\Data\DTO\DetectAddonModuleDTO;
use App\Core\Enums\AddOnStatus;

class AddonsUpdater
{
    private $addOns = [];

    function __construct(
        private AddOnInterface $repository
    )
    { }


    public function init(): void 
    {
        $this->addOns = [];
        $addOns = $this->repository->list(DetectAddonsCollectionFactory::class);
        foreach($addOns AS $addOn) {
            $this->addOns[$addOn->getAlias()] = $addOn;
        }
    }


    public function addOrUpdateAddon(DetectAddonModuleDTO $module): bool 
    {
        $addOnAlias = $module->getProvider()->getAlias();
        $addOn = $this->addOns[$addOnAlias] ?? new DetectAddonsEntity();

        if (
            ($addOn->getStatus() && $addOn->getVersion() === $module->getVersion())
            || !$module->getProvider()->isAddon()
        ) {
            $this->dropUnchanged($addOnAlias);
            return false;
        }
 
        $addOn->setVersion($module->getVersion());
        $addOn->setStatus(AddOnStatus::ADDON_STATUS_ENABLED->value);
        $addOn->setAlias($addOnAlias);
        $addOn->setBlockType($module->getProvider()->getBlockType());
        $addOn->setTitle($module->getProvider()->getTitle());
        $addOn->setDescription($module->getProvider()->getDescription());
        $addOn->setLanguage($module->getProvider()->getLanguage());
        
        
        $this->repository->save($addOn);
        //$addOn->save();

        $this->dropUnchanged($addOnAlias);
        return true;
    }

    
    public function clear(): void 
    {
        foreach($this->addOns AS $addOn) {
            $this->repository->changeStatus(
                $addOn->getId(), 
                AddOnStatus::ADDON_STATUS_REMOVED->value
            );
        }
    }

    private function dropUnchanged($addOnAlias): void 
    {
        if (isset($this->addOns[$addOnAlias])) {
            unset($this->addOns[$addOnAlias]);
        }
    }
}