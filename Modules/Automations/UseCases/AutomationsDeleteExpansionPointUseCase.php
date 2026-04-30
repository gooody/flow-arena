<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Infrastructure\AutomationExpansionPoint\Contracts\AutomationExpansionPointInterface;	 

/**
 * Class AutomationsDeleteExpansionPointUseCase
 * @package Modules\Automations
 *
 * @property  AutomationExpansionPointInterface $repository
 */
class AutomationsDeleteExpansionPointUseCase extends AbstractUseCase
{
    public function __construct( 
			private AutomationExpansionPointInterface $repository
	)
    { }

    /**
     * @return void
     */
    public function execute(int $automationId, int $addonId, string $key): void
    {
		$this->repository->deleteExpansionPoint($automationId, $addonId, $key);
    }
    
}
