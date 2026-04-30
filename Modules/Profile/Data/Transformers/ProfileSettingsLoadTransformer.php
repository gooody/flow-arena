<?php

namespace Modules\Profile\Data\Transformers;

use App\Common\Base\Transformers\AbstractTransformer;
use Modules\Profile\Domain\Entities\ProfileSettingsLoadCollection;

/**
 * Class ProfileSettingsLoadTransformer
 * @package Modules\Profile
 * @property  $ProfileSettingsLoadCollection $profileSettingsLoadCollection
 */
class ProfileSettingsLoadTransformer extends AbstractTransformer
{
    
    public function __construct( 
		private ProfileSettingsLoadCollection $profileSettingsLoadCollection
	)
    { }
    
    protected function transform(): array
    {
        $settings = [];
        foreach ($this->profileSettingsLoadCollection AS $item) {
            $settings[$item->getKey()] = $item->getValue(); 
        }
        
        return [
            "settings" => $settings,
        ];
    }
}
