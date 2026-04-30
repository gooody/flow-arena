<?php

namespace Modules\AddOns\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Infrastructure\AddOn\Contracts\AddOnInterface;	 
use Modules\AddOns\Domain\Factories\AddOnsListCollectionFactory;
use Modules\AddOns\Domain\Entities\AddOnsListCollection;

/**
 * Class AddOnsListUseCase
 * @package Modules\AddOns
 *
 * @property AddOnInterface $repository,
 */
class AddOnsListUseCase extends AbstractUseCase
{
    public function __construct(
        private AddOnInterface $repository,
    )
    { }

    /**
     * @return AddOnsListCollection
     */
    public function execute(): AddOnsListCollection
    {
        return $this->repository->getAddOns(AddOnsListCollectionFactory::class) ;
    }
}
