<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Infrastructure\AutomationAddOn\Contracts\AutomationAddOnInterface;	 

/**
 * Class AutomationsDeleteAddonUseCase
 * @package Modules\Automations
 *
 * @property AutomationAddOnInterface $repository
 */
class AutomationsDeleteAddonUseCase extends AbstractUseCase
{
    public function __construct(
        private AutomationAddOnInterface $repository
    )
    { }

    /**
     * @return void
     */
    public function execute(int $automationId, int $automationAddonId): void
    {
        $this->repository->deleteAddon($automationId, $automationAddonId);
    }
}
