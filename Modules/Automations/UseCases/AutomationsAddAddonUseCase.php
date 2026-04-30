<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\Automations\Data\DTO\AutomationsAddAddonDTO;
use App\Infrastructure\AddOn\Contracts\AddOnInterface;	 
use App\Infrastructure\AutomationAddOn\Contracts\AutomationAddOnInterface;	 
use App\Infrastructure\AutomationExpansionPoint\Contracts\AutomationExpansionPointInterface;	 
use Modules\Automations\Domain\Factories\AutomationsAddAddonFindEntityFactory;
use Modules\Automations\Domain\Entities\AutomationsAddAddonEntity;
use Modules\Automations\Data\DTO\AutomationsAddAddonResultDTO;
use Modules\Automations\Domain\Factories\AutomationsAddAddonExpansionPointEntityFactory;

/**
 * Class AutomationsAddAddonUseCase
 * @package Modules\Automations
 * @property  AddOnInterface $addOnRepository
 * @property  AutomationAddOnInterface $automationAddOnRepository
 * @property  AutomationExpansionPointInterface $expansionPointRepository,
 */
class AutomationsAddAddonUseCase extends AbstractUseCase
{
    public function __construct(
			private AddOnInterface $addOnRepository,
			private AutomationAddOnInterface $automationAddOnRepository,
			private AutomationExpansionPointInterface $expansionPointRepository
	)
    { }

    /**
     * @return void;
     */
    public function execute(int $automationId, AutomationsAddAddonDTO $automationsAddAddonDTO) :AutomationsAddAddonResultDTO
    {
        $addOn = $this->addOnRepository->load( $automationsAddAddonDTO->getAddOnId(), AutomationsAddAddonFindEntityFactory::class );

        $automationsAddAddonEntity = new AutomationsAddAddonEntity(
            $automationId,
            $automationsAddAddonDTO->getAddOnId(),
            $addOn->getAlias(),
            $automationsAddAddonDTO->getX(),
            $automationsAddAddonDTO->getY()
        );

        $this->automationAddOnRepository->save( $automationsAddAddonEntity );
       
        $expansionPoint = $this->expansionPointRepository
                    ->load( $automationsAddAddonDTO->getExpansionPointId(), AutomationsAddAddonExpansionPointEntityFactory::class );

        $expansionPoint->setToAutomationAddOnId( $automationsAddAddonEntity->getId() );
        $this->expansionPointRepository->setTo( $expansionPoint );

        return new AutomationsAddAddonResultDTO(
            $automationsAddAddonEntity,
            $expansionPoint            
        );
    }

}
