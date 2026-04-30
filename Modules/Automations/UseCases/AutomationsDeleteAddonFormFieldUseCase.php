<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Infrastructure\AutomationAddOnOption\Contracts\AutomationAddOnOptionInterface;	 

/**
 * Class AutomationsDeleteAddonFormFieldUseCase
 * @package Modules\Automations
 * @property AutomationAddOnOptionInterface $repository
 */
class AutomationsDeleteAddonFormFieldUseCase extends AbstractUseCase
{
    public function __construct(
        private AutomationAddOnOptionInterface $repository
    )
    { }

    /**
     * @param int $automationId
     * @param int $addonId
     * @param string $option
     * @return void
     */
    public function execute(int $automationId, int $addonId, string $option): void
    {
        $this->repository->deleteAddonFormField($automationId, $addonId, $option);
    }
}
