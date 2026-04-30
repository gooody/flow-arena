<?php

namespace Modules\AddOns\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;
use App\Common\AddOns\Contracts\ModuleInterface;

/**
 * Class DetectAddonModuleDTO
 * @package Modules\AddOns
 * @property string $provider
 * @property string $version
 */
class DetectAddonModuleDTO extends AbstractDTO
{
    public function __construct(
        private ModuleInterface $provider,
        private string $version
    )
    { }

    /**
     * Getter for $provider
     * @return ModuleInterface
     */
    public function getProvider(): ModuleInterface
    {
        return $this->provider;
    }

    /**
     * Getter for $version
     * @return string
     */
    public function getVersion(): string
    {
        return $this->version;
    }
}
