<?php

namespace Modules\UserGroups\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\UserGroups\Data\DTO\UserGroupsCreateDTO;
use App\Infrastructure\UserGroup\Contracts\UserGroupInterface;	 
use App\Infrastructure\UserGroupAddOn\Contracts\UserGroupAddOnInterface;	 
use App\Infrastructure\UserGroupPermission\Contracts\UserGroupPermissionInterface;	 
use Modules\UserGroups\Domain\Entities\UserGroupsCreateEntity;
use Modules\UserGroups\Domain\Entities\UserGroupsCreateAddonEntity;
use Modules\UserGroups\Domain\Entities\UserGroupsCreatePermissionEntity;

/**
 * Class UserGroupsCreateUseCase
 * @package Modules\UserGroups
 *
 * @property  UserGroupInterface $userGroupRepository
 * @property  UserGroupAddOnInterface $userGroupAddOnRepository
 * @property  UserGroupPermissionInterface $userGroupPermissionRepository
 */
class UserGroupsCreateUseCase extends AbstractUseCase
{
    public function __construct( 
		private UserGroupInterface $userGroupRepository,
		private UserGroupAddOnInterface $userGroupAddOnRepository,
		private UserGroupPermissionInterface $userGroupPermissionRepository
    ) 
    { }

    /**
     * @param UserGroupsCreateDTO $userGroupsCreateDTO 
     * @return void
     */
    public function execute(UserGroupsCreateDTO $userGroupsCreateDTO): void
    {
        // create UserGroup
        $userGroup = new UserGroupsCreateEntity(
                    $userGroupsCreateDTO->getTitle(),
                    !!$userGroupsCreateDTO->getActive()
                );
        $this->userGroupRepository->create($userGroup);

        // add UserGroup Addon
        $newAddons = [];
        foreach($userGroupsCreateDTO->getAvailableAddOns() AS $addonId) {
            $newAddons[] = new UserGroupsCreateAddonEntity($userGroup->getId(), $addonId);
        }
        $this->userGroupAddOnRepository->addRelations($newAddons);
        
        // add UserGroup Permission
        $permissions = [];
        foreach($userGroupsCreateDTO->getPermissions() AS $permission) {
            $permissions[] = new UserGroupsCreatePermissionEntity($userGroup->getId(), $permission);
        }
        $this->userGroupPermissionRepository->addRelations($permissions);
    }
}
