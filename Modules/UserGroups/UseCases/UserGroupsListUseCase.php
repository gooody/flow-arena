<?php

namespace Modules\UserGroups\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\UserGroups\Domain\Entities\UserGroupsListCollection;
use Modules\UserGroups\Domain\Factories\UserGroupsListCollectionFactory;
use App\Infrastructure\UserGroup\Contracts\UserGroupInterface;	 


/**
 * Class UserGroupsListUseCase
 * @package Modules\UserGroups
 *
 * @property UserGroupInterface $repository
 */
class UserGroupsListUseCase extends AbstractUseCase
{
    public function __construct(
        private UserGroupInterface $repository,
    )
    { }

    /**
     * @return UserGroupsListCollection
     */
    public function execute(): UserGroupsListCollection
    {
        return $this->repository->list( UserGroupsListCollectionFactory::class );
    }
}
