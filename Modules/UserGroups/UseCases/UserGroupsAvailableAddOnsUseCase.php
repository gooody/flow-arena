<?php

namespace Modules\UserGroups\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\UserGroups\Domain\Entities\UserGroupsAvailableAddOnsCollection;
use App\Infrastructure\AddOn\Contracts\AddOnInterface;	
use Modules\UserGroups\Domain\Factories\UserGroupsAvailableAddOnsCollectionFactory; 

/**
 * Class UserGroupsAvailableAddOnsUseCase
 * @package Modules\UserGroups
 *
 * @property  AddOnInterface $repository,
 */

class UserGroupsAvailableAddOnsUseCase extends AbstractUseCase
{
    public function __construct( 
			private AddOnInterface $repository,
	)
    { }

    /**
     * @return UserGroupsAvailableAddOnsCollection
     */
    public function execute(): UserGroupsAvailableAddOnsCollection
    {
        return $this->repository->getAvailableAddOns(UserGroupsAvailableAddOnsCollectionFactory::class);
    }
    
}
