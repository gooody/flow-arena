<?php

namespace Modules\Users\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\Users\Domain\Entities\UsersLoadEntity;

/**
 * Class UsersLoadTransformer
 * @package Modules\Users
 *
 * @property UsersLoadEntity $user
 */
class UsersLoadTransformer extends AbstractTransformer
{
    public function __construct(
        private UsersLoadEntity $user
    )
    { }

    protected function transform(): array
    {
        $accessGroups = [];
        foreach( $this->user->getGroupMembership() AS $item) {
            $accessGroups[] = $item->getUserGroupId();
        }

        $automations = [];
        foreach( $this->user->getAutomations() AS $item) {
            $automations[] = [
                        'id' => $item->getId(),
                        'title' => $item->getTitle(),
                    ];
        }

        return [
            "user" => [
                'id' => $this->user->getId(),
                'name' => $this->user->getName(),
                'lastName' => $this->user->getLastName(),
                'email' => $this->user->getEmail(),
                'active' => $this->user->getActive(),
                'createdAt' => $this->user->getCreatedAt(),
                'accessGroups' => $accessGroups,
                'automations' => $automations,
            ]
        ];
    }
}
