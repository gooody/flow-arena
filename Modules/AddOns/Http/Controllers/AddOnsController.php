<?php

namespace Modules\AddOns\Http\Controllers;

use App\Common\Base\Http\Controllers\Controller;
use Modules\AddOns\UseCases\AddOnsListUseCase;
use Modules\AddOns\Data\Transformers\AddOnsListTransformer;
use Modules\AddOns\UseCases\AddOnsLoadUseCase;
use Modules\AddOns\Data\Transformers\AddOnsLoadTransformer;
use Modules\AddOns\Http\Requests\AddOnsStatusChangeRequest;
use Modules\AddOns\Data\Factories\AddOnsStatusChangeDTOFactory;
use Modules\AddOns\UseCases\AddOnsStatusChangeUseCase;
use App\Common\Base\Transformers\DefaultUpdatedTransformer;

class AddOnsController extends Controller
{
    /**
    * Load a listing of add-ons.
    * @url /api/add-on/list
    * @method GET
    * @routeName api.add-on.list
    * @param AddOnsListUseCase $useCase
    */
    public function list(AddOnsListUseCase $useCase)
    {
        try {
            $useCaseResult = $useCase->execute();
            $result = (new AddOnsListTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
    * Load a add-on data
    * @url /api/add-on/load/{id}
    * @method GET
    * @routeName api.add-on.load
    * @param inAddOnsLoadUseCase $useCase
    * @param int $id
    */
    public function load(AddOnsLoadUseCase $useCase, int $id)
    {
        try {
            $useCaseResult = $useCase->execute($id);
            $result = (new AddOnsLoadTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
    * Change add-on status
    * @url /api/add-on/status-change/{id}
    * @method PATCH
    * @routeName api.add-on.status-change
    * @param AddOnsStatusChangeRequest $request
    * @param AddOnsStatusChangeUseCase $useCase
    * @param int $id
    */
    public function statusChange(AddOnsStatusChangeRequest $request, AddOnsStatusChangeUseCase $useCase, int $id)
    {
        try {
            $addOnsStatusChangeDTO = (new AddOnsStatusChangeDTOFactory())->create($request);

            $useCaseResult = $useCase->execute($id, $addOnsStatusChangeDTO);
            $result = (new DefaultUpdatedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }
}
