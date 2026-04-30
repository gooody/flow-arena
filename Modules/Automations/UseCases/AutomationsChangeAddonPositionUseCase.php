<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\Automations\Data\DTO\AutomationsChangeAddonPositionDTO;
use App\Infrastructure\AutomationAddOn\Contracts\AutomationAddOnInterface;	 
use Illuminate\Support\Facades\Auth;
use Modules\Automations\Domain\Entities\AutomationsChangeAddonPositionEntity;

/**
 * Class AutomationsChangeAddonPositionUseCase
 * @package Modules\Automations
 *
 * @property  AutomationAddOnInterface $repository
 */
class AutomationsChangeAddonPositionUseCase extends AbstractUseCase
{
    public function __construct(
			private AutomationAddOnInterface $repository
	)
    { }

    /**
     * @return void
     */
    public function execute(int $automationId, AutomationsChangeAddonPositionDTO $automationsChangeAddonPositionDTO): void
    {
        $this->repository->changePosition(new AutomationsChangeAddonPositionEntity(
            Auth::id(),
            $automationId,
            $automationsChangeAddonPositionDTO->getId(),
            $automationsChangeAddonPositionDTO->getX(),
            $automationsChangeAddonPositionDTO->getY()
        ));
    }

}
