<?php

namespace Modules\Automations\UseCases;
use App\Common\Base\UseCases\AbstractUseCase;
use Modules\Automations\Domain\Entities\AutomationsAddonListCollection;
use App\Infrastructure\AddOn\Contracts\AddOnInterface;	 
use Illuminate\Support\Facades\Auth;
use Modules\Automations\Domain\Factories\AutomationsAddonListCollectionFactory;


/**
 * Class AutomationsAddonListUseCase
 * @package Modules\Automations
 * @property  AddOnInterface $repository,
 */
class AutomationsAddonListUseCase extends AbstractUseCase
{
    public function __construct(
			private AddOnInterface $repository,
	)
    { }

    /**
     * @return AutomationsAddonListCollection
     */
    public function execute(): AutomationsAddonListCollection
    {
        $userId = Auth::id(); 
        return $this->repository->getAvailableUserAddOnList($userId, AutomationsAddonListCollectionFactory::class);
    }

}
