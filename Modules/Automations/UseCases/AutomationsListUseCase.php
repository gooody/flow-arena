<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\Automations\Domain\Entities\AutomationsListCollection;
use App\Infrastructure\Automation\Contracts\AutomationInterface;	
use Modules\Automations\Domain\Factories\AutomationsListCollectionFactory; 


/**
 * Class AutomationsListUseCase
 * @package Modules\Automations
 *
 * @property  AutomationInterface $repository,
 */
class AutomationsListUseCase extends AbstractUseCase
{
    public function __construct(
			private AutomationInterface $repository,
	)
    { }

    /**
     * @return AutomationsListCollection
     */
    public function execute(): AutomationsListCollection
    {
        return $this->repository->getUserAutomations(AutomationsListCollectionFactory::class);
    }

}
