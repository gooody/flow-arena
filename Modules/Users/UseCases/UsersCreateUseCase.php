<?php

namespace Modules\Users\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\Users\Data\DTO\UsersCreateDTO;
use App\Infrastructure\User\Contracts\UserInterface;
use App\Infrastructure\UserGroupMembership\Contracts\UserGroupMembershipInterface;
use Modules\Users\Domain\Entities\UsersCreateEntity; 
use Modules\Users\Domain\Entities\UsersCreateAccessGroupEntity;
use Illuminate\Support\Facades\Hash;

/**
 * Class UsersCreateUseCase
 * @package Modules\Users
 *
 * @property  UserInterface $userRepository
 * @property  UserGroupMembershipInterface $userGroupMembershipRepository
 */
class UsersCreateUseCase extends AbstractUseCase
{
    public function __construct( 
			private UserInterface $userRepository,
			private UserGroupMembershipInterface $userGroupMembershipRepository
    ) 
    { }

    /**
     * @param UsersCreateDTO $usersCreateDTO 
     * @return void
     */
    public function execute(UsersCreateDTO $usersCreateDTO): void
    {
		$userEntity = new UsersCreateEntity(
            $usersCreateDTO->getName(),
            $usersCreateDTO->getLastName(),
            $usersCreateDTO->getEmail(),
            $usersCreateDTO->getActive(),
            Hash::make( $usersCreateDTO->getPassword() ) 
        );

        $this->userRepository->create($userEntity);
        foreach ($usersCreateDTO->getAccessGroups() AS $accessGroupId ) {
            $usersCreateAccessGroupEntity = new UsersCreateAccessGroupEntity(
                $userEntity->getId(),
                $accessGroupId
            );
            $this->userGroupMembershipRepository->create($usersCreateAccessGroupEntity);
        }
    }
}
