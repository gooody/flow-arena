<?php

namespace Modules\UserGroups\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Infrastructure\UserGroup\Contracts\UserGroupInterface;	 
use Modules\UserGroups\Domain\Factories\UserGroupsLoadFactory;
use Modules\UserGroups\Domain\Entities\UserGroupsLoadEntity;

/**
 * Class UserGroupsLoadUseCase
 * @package Modules\UserGroups
 *
 * @property  UserGroupInterface $repository
 */
class UserGroupsLoadUseCase extends AbstractUseCase
{
    public function __construct( 
		private UserGroupInterface $repository,
	)
    { }

    /**
     * @param int $userGroupId
     * @return UserGroupsLoadEntity
     */
    public function execute(int $userGroupId): UserGroupsLoadEntity
    {
        return $this->repository->load($userGroupId, UserGroupsLoadFactory::class);
    }
    
}
