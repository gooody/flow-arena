<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\Automations\Data\DTO\AutomationsUpdateDTO;
use App\Infrastructure\Automation\Contracts\AutomationInterface;	 
use Modules\Automations\Domain\Factories\AutomationsUpdateEntityFactory;

/**
 * Class AutomationsUpdateUseCase
 * @package Modules\Automations
 * @property AutomationInterface $repository
 */
class AutomationsUpdateUseCase extends AbstractUseCase
{
    public function __construct(
        private AutomationInterface $repository
    )
    { }

    /**
     * @return void
     */
    public function execute(int $id, AutomationsUpdateDTO $automationsUpdateDTO): void
    {
        $automation = $this->repository->load($id, AutomationsUpdateEntityFactory::class);

        $automation->setTitle( $automationsUpdateDTO->getTitle() );
        $automation->setStatus( $automationsUpdateDTO->getStatus() );
        $this->repository->save( $automation );
    }
}
