<?php

namespace Modules\UserGroups\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Infrastructure\UserGroup\Contracts\UserGroupInterface;	 
use App\Infrastructure\UserGroupAddOn\Contracts\UserGroupAddOnInterface;	 
use App\Infrastructure\UserGroupPermission\Contracts\UserGroupPermissionInterface;	 
use Modules\UserGroups\Data\DTO\UserGroupsSaveDTO;
use Modules\UserGroups\Domain\Factories\UserGroupsSaveEntityFactory;
use Modules\UserGroups\Domain\Entities\UserGroupsSaveAddonEntity;
use Modules\UserGroups\Domain\Entities\UserGroupsSavePermissionEntity;

/**
 * Class UserGroupsSaveUseCase
 * @package Modules\UserGroups
 *
 * @property  UserGroupInterface $userGroupRepository
 * @property  UserGroupAddOnInterface $userGroupAddOnRepository
 * @property  UserGroupPermissionInterface $userGroupPermissionRepository
 */
class UserGroupsSaveUseCase extends AbstractUseCase
{
    public function __construct( 
		private UserGroupInterface $userGroupRepository,
		private UserGroupAddOnInterface $userGroupAddOnRepository,
		private UserGroupPermissionInterface $userGroupPermissionRepository
	)
    {  }

    /**
     * @return void
     */
    public function execute(int $userGroupId, UserGroupsSaveDTO $userGroupsSaveDTO): void
    {
        // update UserGroup
		$userGroup = $this->userGroupRepository->load($userGroupId, UserGroupsSaveEntityFactory::class);
        $userGroup->setActive(!!$userGroupsSaveDTO->getActive());
        $userGroup->setTitle($userGroupsSaveDTO->getTitle());
        $this->userGroupRepository->save($userGroup);
        
        // update UserGroup Addon
        $this->userGroupAddOnRepository->deleteByUserGroup( $userGroup->getId() );
        $newAddons = [];
        foreach($userGroupsSaveDTO->getAvailableAddOns() AS $addonId) {
            $newAddons[] = new UserGroupsSaveAddonEntity($userGroupId, $addonId);
        }
        $this->userGroupAddOnRepository->addRelations($newAddons);
        
        // update UserGroup Permission
        $this->userGroupPermissionRepository->deleteByUserGroup( $userGroup->getId() );
        $permissions = [];
        foreach($userGroupsSaveDTO->getPermissions() AS $permission) {
            $permissions[] = new UserGroupsSavePermissionEntity($userGroupId, $permission);
        }
        $this->userGroupPermissionRepository->addRelations($permissions);

    }
    
}
