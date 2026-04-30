<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Models\AutomationExpansionPoint;
use Modules\Automations\Data\DTO\AutomationsCreateExpansionPointDTO;
use App\Infrastructure\AutomationExpansionPoint\Contracts\AutomationExpansionPointInterface;	 
use Modules\Automations\Domain\Entities\AutomationsCreateExpansionPointEntity;
/**
 * Class AutomationsCreateExpansionPointUseCase
 * @package Modules\Automations
 * @property  AutomationExpansionPointInterface $repository
 */
class AutomationsCreateExpansionPointUseCase extends AbstractUseCase
{
    public function __construct( 
            private AutomationExpansionPointInterface $repository
    ) 
    { }

    /**
     * @param int $automationId
     * @param int $addonId
     * @param AutomationsCreateExpansionPointDTO $automationsCreateExpansionPointDTO
     * @return AutomationsCreateExpansionPointEntity
     */
    public function execute(
        int $automationId, 
        int $addonId, 
        AutomationsCreateExpansionPointDTO $automationsCreateExpansionPointDTO
    ): AutomationsCreateExpansionPointEntity
    {
        $expansionPointEntity = new AutomationsCreateExpansionPointEntity(
                        $automationId,
                        $addonId, 
                        $automationsCreateExpansionPointDTO->getTo(),
                        $automationsCreateExpansionPointDTO->getX(),
                        $automationsCreateExpansionPointDTO->getY(),
                        $automationsCreateExpansionPointDTO->getKey(),
                        $automationsCreateExpansionPointDTO->getLabel()
                    );

        $this->repository->create($expansionPointEntity);
        return $expansionPointEntity;
    }
    
}
