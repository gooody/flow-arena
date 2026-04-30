<?php

namespace Modules\UserGroups\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\UserGroups\Domain\Entities\UserGroupsAvailableServersCollection;
use \App\Infrastructure\UserSetting\Contracts\UserSettingInterface;	 

/**
 * Class UserGroupsAvailableServersUseCase
 * @package Modules\UserGroups
 *
 * @property UserSettingInterface $repository,
 */
class UserGroupsAvailableServersUseCase extends AbstractUseCase
{
    public function __construct(
        private UserSettingInterface $repository,
    )
    { }

    /**
     * @return UserGroupsAvailableServersCollection
     */
    public function execute(): UserGroupsAvailableServersCollection
    {
        return new UserGroupsAvailableServersCollection([]); // $this->repository->getServers();
    }
}
