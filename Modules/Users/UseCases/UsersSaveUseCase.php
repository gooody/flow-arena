<?php

namespace Modules\Users\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\Users\Data\DTO\UsersSaveDTO;
use App\Infrastructure\User\Contracts\UserInterface;
use App\Infrastructure\UserGroupMembership\Contracts\UserGroupMembershipInterface;	 
use Modules\Users\Domain\Factories\UsersSaveEntityFactory;
use Modules\Users\Domain\Entities\UsersSaveAccessGroupEntity;
use Illuminate\Support\Facades\Hash;

/**
 * Class UsersSaveUseCase
 * @package Modules\Users
 *
 * @property  UserInterface $userRepository
 * @property  UserGroupMembershipInterface $userGroupMembershipRepository
 */
class UsersSaveUseCase extends AbstractUseCase
{
    public function __construct( 
			private UserInterface $userRepository,
			private UserGroupMembershipInterface $userGroupMembershipRepository
	)
    { }

    /**
     * @param int $userId 
     * @param UsersSaveDTO $usersSaveDTO 
     * @return void
     */
    public function execute(int $userId, UsersSaveDTO $usersSaveDTO ): void
    {
		$userEntity = $this->userRepository->load($userId, UsersSaveEntityFactory::class);
        $userEntity->setName( $usersSaveDTO->getName() );
        $userEntity->setLastName( $usersSaveDTO->getLastName() );
        $userEntity->setActive( $usersSaveDTO->getActive() );
        
        if ($usersSaveDTO->isPassword()) {
            $userEntity->setPassword( 
                Hash::make( $usersSaveDTO->getPassword() ) 
            );
        }
        $this->userRepository->save($userEntity);

        $this->userGroupMembershipRepository->clearByUserId( $userId );
        foreach ($usersSaveDTO->getAccessGroups() AS $accessGroupId ) {
            $usersSaveAccessGroupEntity = new UsersSaveAccessGroupEntity(
                $userId,
                $accessGroupId
            );
            $this->userGroupMembershipRepository->create($usersSaveAccessGroupEntity);
        }
    }
}
