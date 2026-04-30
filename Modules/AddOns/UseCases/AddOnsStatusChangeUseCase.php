<?php

namespace Modules\AddOns\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\AddOns\Data\DTO\AddOnsStatusChangeDTO;
use App\Infrastructure\AddOn\Contracts\AddOnInterface;	
use App\Core\Enums\AddOnStatus; 

/**
 * Class AddOnsStatusChangeUseCase
 * @package Modules\AddOns
 *
 * @property AddOnInterface $repository
 */
class AddOnsStatusChangeUseCase extends AbstractUseCase
{
    public function __construct(
        private AddOnInterface $repository
    )
    { }

    /**
     * @return void
     */
    public function execute(int $addOnId, AddOnsStatusChangeDTO $addOnsStatusChangeDTO): void
    {
        $this->repository->changeStatus(
                $addOnId, 
                AddOnStatus::fromLabel( $addOnsStatusChangeDTO->getStatus() )->value
            );
    }
}
