<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Models\Automation;
use App\Infrastructure\Automation\Contracts\AutomationInterface;	 
use Modules\Automations\Domain\Factories\AutomationsLoadEntityFactory;
use Modules\Automations\Domain\Entities\AutomationsLoadEntity;

/**
 * Class AutomationsLoadUseCase
 * @package Modules\Automations
 *
 * @property private AutomationInterface $repository
 */
class AutomationsLoadUseCase extends AbstractUseCase
{
    public function __construct(
		private	AutomationInterface $repository,
	)
    { }

    /**
     * @return AutomationsLoadEntity
     */
    public function execute(int $id): AutomationsLoadEntity
    {
        return $this->repository->getUserAutomation($id, AutomationsLoadEntityFactory::class);
    }

}
