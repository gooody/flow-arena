<?php

namespace Modules\Automations\Data\DTO;

use App\Common\Base\Data\DTO\AbstractDTO;
use Modules\Automations\Domain\Entities\AutomationsAddAddonEntity;
use Modules\Automations\Domain\Entities\AutomationsAddAddonExpansionPointEntity;

/**
 * Class AutomationsAddAddonResultDTO
 * @package Modules\Automations
 * @property AutomationsAddAddonEntity $automationsAddAddonEntity
 * @property AutomationsAddAddonExpansionPointEntity $from
 */
class AutomationsAddAddonResultDTO extends AbstractDTO
{
    public function __construct(
        private AutomationsAddAddonEntity $automationsAddAddonEntity,
        private AutomationsAddAddonExpansionPointEntity $automationsAddAddonExpansionPointEntity
    )
    { }

    /**
     * Getter for $automationsAddAddonEntity
     * @return AutomationsAddAddonEntity
     */
    public function getAutomationsAddAddon(): AutomationsAddAddonEntity
    {
        return $this->automationsAddAddonEntity;
    }

    /**
     * Getter for $automationsAddAddonExpansionPointEntity
     * @return AutomationsAddAddonExpansionPointEntity
     */
    public function getAutomationsAddAddonExpansionPoint(): AutomationsAddAddonExpansionPointEntity
    {
        return $this->automationsAddAddonExpansionPointEntity;
    }
}
