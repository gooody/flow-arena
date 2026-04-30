<?php

namespace Modules\Profile\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use App\Infrastructure\User\Contracts\CurrentUserInterface;	  
use Modules\Profile\Domain\Factories\ProfileSaveEntityFactory;
use Modules\Profile\Domain\Entities\ProfileSaveEntity;

/**
 * Class ProfileLoadUseCase
 * @package Modules\Profile
 * @property CurrentUserInterface $repository
 */
class ProfileLoadUseCase extends AbstractUseCase
{
    public function __construct( 
        private CurrentUserInterface $repository,
    )
    { }

    /**
     * @return ProfileSaveEntity
     */
    public function execute( ): ProfileSaveEntity
    {
        return $this->repository->load( ProfileSaveEntityFactory::class );
    }
    
}
