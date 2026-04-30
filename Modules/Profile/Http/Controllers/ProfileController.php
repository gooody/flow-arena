<?php

namespace Modules\Profile\Http\Controllers;

use App\Common\Base\Http\Controllers\Controller;
use Modules\Profile\UseCases\ProfileLoadUseCase;
use Modules\Profile\Data\Transformers\ProfileLoadTransformer;
use Modules\Profile\Http\Requests\ProfileSaveRequest;
use Modules\Profile\Data\Factories\ProfileSaveDTOFactory;
use Modules\Profile\UseCases\ProfileSaveUseCase;
use App\Common\Base\Transformers\DefaultSavedTransformer;

class ProfileController extends Controller
{
    /**
    * Load profile
    * @url /api/profile/
    * @method GET
    * @routeName api.profile.load
    * @param ProfileLoadUseCase $useCase
    */
    public function load(ProfileLoadUseCase $useCase)
    {
        try {
            $useCaseResult = $useCase->execute();
            $result = (new ProfileLoadTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
    * Update profile
    * @url /api/profile/save
    * @method POST
    * @routeName api.profile.save
    * @param ProfileSaveRequest $request
    * @param ProfileSaveUseCase $useCase
    */
    public function save(ProfileSaveRequest $request, ProfileSaveUseCase $useCase)
    {
        try {
            $profileSaveDTO = (new ProfileSaveDTOFactory())->create($request);

            $useCase->execute($profileSaveDTO);
            $result = (new DefaultSavedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }
}
