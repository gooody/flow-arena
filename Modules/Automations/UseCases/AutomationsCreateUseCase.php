<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Illuminate\Support\Facades\Auth;
use Modules\Automations\Data\DTO\AutomationsCreateDTO;
use App\Infrastructure\AddOn\Contracts\AddOnInterface;	 
use App\Infrastructure\Automation\Contracts\AutomationInterface;	 
use App\Infrastructure\AutomationAddOn\Contracts\AutomationAddOnInterface;	 
use App\Infrastructure\AutomationExpansionPoint\Contracts\AutomationExpansionPointInterface;
use Modules\Automations\Domain\Factories\AutomationsCreateAddOnEntityFactory;
use Modules\Automations\Domain\Entities\AutomationsCreateEntity;
use Modules\Automations\Domain\Entities\AutomationsCreateAutomationAddOnEntity;
use Modules\Automations\Domain\Entities\AutomationsCreateAutomationExpansionPointEntity;

/**
 * Class AutomationsCreateUseCase
 * @package Modules\Automations
 *
 * @property  AddOnInterface $addOnRepository
 * @property  AutomationInterface $automationRepository
 * @property  AutomationAddOnInterface $automationAddOnRepository
 * @property  AutomationExpansionPointInterface $automationExpansionPointRepository
 */
class AutomationsCreateUseCase extends AbstractUseCase
{
    public function __construct(
		private AddOnInterface $addOnRepository,
		private AutomationInterface $automationRepository,
		private AutomationAddOnInterface $automationAddOnRepository,
		private AutomationExpansionPointInterface $automationExpansionPointRepository
	)
    { }

    /**
     * @return AutomationsCreateEntity
     */
    public function execute(AutomationsCreateDTO $automationsCreateDTO): AutomationsCreateEntity
    {
        $addOn = $this->addOnRepository->load( 
                    $automationsCreateDTO->getAddOnId(), 
                    AutomationsCreateAddOnEntityFactory::class 
                );

        $automationsCreateEntity = new AutomationsCreateEntity(
            Auth::id(),
            $automationsCreateDTO->getTitle(),
            $addOn->getAlias(),
        );


        $this->automationRepository->create($automationsCreateEntity);
        
        $automationAddOnEntity = new AutomationsCreateAutomationAddOnEntity(
            $automationsCreateEntity->getId(),
            $automationsCreateDTO->getAddOnId(),
            $addOn->getAlias(),
            0,
            0
        );
        $this->automationAddOnRepository->save($automationAddOnEntity);

        $automationsCreateEntity->setInitialAutomationAddOnId(
            $automationAddOnEntity->getId()
        );
        $this->automationRepository->updateInitialAutomationAddOnId($automationsCreateEntity);


        $expansionPointEntity = new AutomationsCreateAutomationExpansionPointEntity(
            $automationsCreateEntity->getId(),
            $automationAddOnEntity->getId(),
            null,
            150,
            150,
            '',
            ''
        );
        $this->automationExpansionPointRepository->create($expansionPointEntity);

        return $automationsCreateEntity;        
    }

}
