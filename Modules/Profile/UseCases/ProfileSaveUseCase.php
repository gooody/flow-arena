<?php

namespace Modules\Profile\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\Profile\Data\DTO\ProfileSaveDTO;
use App\Infrastructure\User\Contracts\CurrentUserInterface;	 
use Modules\Profile\Domain\Factories\ProfileSaveEntityFactory;
use Illuminate\Support\Facades\Hash;

/**
 * Class ProfileSaveUseCase
 * @package Modules\Profile
 * @property  $profileSaveRepository $profileSaveRepository
 */
class ProfileSaveUseCase extends AbstractUseCase
{
    
    public function __construct( 
        private CurrentUserInterface $repository 
    )
    {  }

    /**
     * @param ProfileSaveDTO $profileSaveDTO 
     * @return void
     */
    public function execute( ProfileSaveDTO $profileSaveDTO ): void
    {
        $userEntity = $this->repository->load( ProfileSaveEntityFactory::class );
        $userEntity->setName( $profileSaveDTO->getName() );
        $userEntity->setLastName( $profileSaveDTO->getLastName() );
        
        if ($profileSaveDTO->isPassword()) {
            $userEntity->setPassword( 
                    Hash::make( $profileSaveDTO->getPassword() )
                );
        }

        $this->repository->save( $userEntity );
    }
    
}
