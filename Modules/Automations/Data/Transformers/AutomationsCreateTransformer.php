<?php

namespace Modules\Automations\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\Automations\Domain\Entities\AutomationsCreateEntity;

/**
 * Class AutomationsCreateTransformer
 * @package Modules\Automations
 * @property AutomationsCreateEntity $automation
 */
class AutomationsCreateTransformer extends AbstractTransformer
{
    public function __construct(
        private AutomationsCreateEntity $automation
    )
    { }

    protected function transform(): array
    {
        return [
            "automation" => [
                'id' => $this->automation->getId(),
            ]
        ];
    }
}
