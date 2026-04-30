<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Infrastructure\AutomationAddOnOption\Contracts\AutomationAddOnOptionInterface;	 
use Modules\Automations\Data\DTO\AutomationsChangeAddonFormFieldDTO;
use Modules\Automations\Domain\Entities\AutomationsChangeAddonFormFieldEntity;
/**
 * Class AutomationsChangeAddonFormFieldUseCase
 * @package Modules\Automations
 * @property  AutomationAddOnOptionInterface $repository
 */
class AutomationsChangeAddonFormFieldUseCase extends AbstractUseCase
{
    public function __construct(
			private AutomationAddOnOptionInterface $repository
	)
    { }

    /**
     * @param int $automationId
     * @param int $addonId
     * @param AutomationsChangeAddonFormFieldDTO $automationsChangeAddonFormFieldDTO
     * @return mixed
     */
    public function execute(
        int $automationId, 
        int $addonId, 
        AutomationsChangeAddonFormFieldDTO $automationsChangeAddonFormFieldDTO
    ): void
    {
        $this->repository->addOrChange( new AutomationsChangeAddonFormFieldEntity(
            $automationId, 
            $addonId,
            $automationsChangeAddonFormFieldDTO->getOption(),
            $automationsChangeAddonFormFieldDTO->getValue()
        ) );
    }

}
