<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\Automations\Data\DTO\AutomationsUpdateExpansionPointDTO;
use App\Infrastructure\AutomationExpansionPoint\Contracts\AutomationExpansionPointInterface;	 

/**
 * Class AutomationsUpdateExpansionPointUseCase
 * @package Modules\Automations
 *
 * @property  AutomationExpansionPointInterface $repository
 */
class AutomationsUpdateExpansionPointUseCase extends AbstractUseCase
{
    public function __construct( 
            private AutomationExpansionPointInterface $repository
    ) 
    { }

    /**
     * @param int $automationId 
     * @param int $addonId 
     * @param AutomationsUpdateExpansionPointDTO $automationsUpdateExpansionPointDTO 
     * @return void
     */
    public function execute(
        int $automationId, 
        int $addonId, 
        AutomationsUpdateExpansionPointDTO $automationsUpdateExpansionPointDTO
    ): void
    {
        $this->repository->updateExpansionPoint(
                $automationId, 
                $addonId, 
                $automationsUpdateExpansionPointDTO->getKey(), 
                $automationsUpdateExpansionPointDTO->getLabel()
            );
    }
    
}
