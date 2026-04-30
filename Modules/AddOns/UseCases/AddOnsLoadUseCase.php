<?php

namespace Modules\AddOns\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Infrastructure\AddOn\Contracts\AddOnInterface;	 
use Modules\AddOns\Domain\Factories\AddOnsLoadEntityFactory;
use Modules\AddOns\Domain\Entities\AddOnsLoadEntity;

/**
 * Class AddOnsLoadUseCase
 * @package Modules\AddOns
 *
 * @property AddOnInterface $repository,
 */
class AddOnsLoadUseCase extends AbstractUseCase
{
    public function __construct(
        private AddOnInterface $repository,
    )
    { }

    /**
     * @return AddOnsLoadEntity
     */
    public function execute(int $id): AddOnsLoadEntity
    {
        return $this->repository->load($id, AddOnsLoadEntityFactory::class);
    }
}
