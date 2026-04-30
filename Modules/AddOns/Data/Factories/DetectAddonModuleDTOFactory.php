<?php
namespace Modules\AddOns\Data\Factories;

use Modules\AddOns\Data\DTO\DetectAddonModuleDTO;
use App\Common\AddOns\Contracts\ModuleInterface;

/**
 * Class DetectAddonModuleDTOFactory 
 * @package Modules\AddOns
 */
class DetectAddonModuleDTOFactory 
{
    /**
     * @param string $provider
     * @param string $version
     * @return DetectAddonModuleDTO
     */
    public function create(ModuleInterface $provider, string $version) : DetectAddonModuleDTO
    {
        return new DetectAddonModuleDTO(
            $provider,
            $version
        );
    }
}
