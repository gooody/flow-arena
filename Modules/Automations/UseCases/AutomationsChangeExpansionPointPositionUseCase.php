<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\Automations\Data\DTO\AutomationsChangeExpansionPointPositionDTO;
use Illuminate\Support\Facades\Auth;
use App\Infrastructure\AutomationExpansionPoint\Contracts\AutomationExpansionPointInterface;	 
use Modules\Automations\Domain\Entities\AutomationsChangeExpansionPointPositionEntity;

/**
 * Class AutomationsChangeExpansionPointPositionUseCase
 * @package Modules\Automations
 *
 * @property AutomationExpansionPointInterface $repository
 */
class AutomationsChangeExpansionPointPositionUseCase extends AbstractUseCase
{
    public function __construct(
        private AutomationExpansionPointInterface $repository
    )
    { }

    /**
     * @param int $automationId
     * @param AutomationsChangeExpansionPointPositionDTO $automationsChangeExpansionPointPositionDTO
     * @return void
     */
    public function execute(int $automationId, AutomationsChangeExpansionPointPositionDTO $automationsChangeExpansionPointPositionDTO): void
    {
        $this->repository->changePosition(new AutomationsChangeExpansionPointPositionEntity(
            Auth::id(),
            $automationId,
            $automationsChangeExpansionPointPositionDTO->getId(),
            $automationsChangeExpansionPointPositionDTO->getX(),
            $automationsChangeExpansionPointPositionDTO->getY()
        ));
    }

}
