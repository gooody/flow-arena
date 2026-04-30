<?php

namespace Modules\Profile\Http\Controllers;

use App\Common\Base\Http\Controllers\Controller;
use Modules\Profile\UseCases\ProfileSettingsLoadUseCase;
use Modules\Profile\Data\Transformers\ProfileSettingsLoadTransformer;
use Modules\Profile\Http\Requests\ProfileSettingsUpdateRequest;
use Modules\Profile\Data\Factories\ProfileSettingsUpdateDTOFactory;
use Modules\Profile\UseCases\ProfileSettingsUpdateUseCase;
use App\Common\Base\Transformers\DefaultSavedTransformer;

class ProfileSettingsController extends Controller
{
    /**
     * Load the specified settings.
     * @url /api/profile/settings/load
     * @method GET
     * @routeName api.profile.settings.load
     * @param ProfileSettingsLoadUseCase $useCase
     */
    public function load(ProfileSettingsLoadUseCase $useCase)
    {
        try {
            $useCaseResult = $useCase->execute();
            $result = (new ProfileSettingsLoadTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
     * Update the specified settings.
     * @url patch:/api/profile/settings/update
     * @method PATCH
     * @routeName api.profile.settings.update
     * @param ProfileSettingsUpdateRequest $request
     * @param ProfileSettingsUpdateUseCase $useCase
     */
    public function update(ProfileSettingsUpdateRequest $request, ProfileSettingsUpdateUseCase $useCase)
    {
        try {
            $profileSettingsUpdateDTO = (new ProfileSettingsUpdateDTOFactory())->create($request);

            $useCase->execute($profileSettingsUpdateDTO);
            $result = (new DefaultSavedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }
}
