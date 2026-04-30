<?php

namespace Modules\Users\Http\Controllers;

use App\Common\Base\Http\Controllers\Controller;
use Modules\Users\Data\Transformers\UsersListTransformer;
use Modules\Users\UseCases\UsersListUseCase;
use Modules\Users\Data\Transformers\UsersLoadTransformer;
use Modules\Users\UseCases\UsersLoadUseCase;
use Modules\Users\Http\Requests\UsersSaveRequest;
use Modules\Users\Data\Factories\UsersSaveDTOFactory;
use Modules\Users\UseCases\UsersSaveUseCase;
use Modules\Users\Data\Transformers\UsersAccessGroupsTransformer;
use Modules\Users\UseCases\UsersAccessGroupsUseCase;
use Modules\Users\Http\Requests\UsersCreateRequest;
use Modules\Users\Data\Factories\UsersCreateDTOFactory;
use Modules\Users\UseCases\UsersCreateUseCase;
use App\Common\Base\Transformers\DefaultSavedTransformer;
use App\Common\Base\Transformers\DefaultCreatedTransformer;


class UsersController extends Controller
{
    /**
    * Load a listing of the Users
    * @url /api/user/list
    * @method GET
    * @routeName api.user.list
    * @param UsersListUseCase $useCase
    */
    public function list(UsersListUseCase $useCase)
    {
        try {
            $useCaseResult = $useCase->execute();
            $result = (new UsersListTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
    * Load a data of the User
    * @url /api/user/load/{id}
    * @method GET
    * @routeName api.user.load
    * @param UsersLoadUseCase $useCase
    * @param int $id
    */
    public function load(UsersLoadUseCase $useCase, int $id)
    {
        try {
            $useCaseResult = $useCase->execute($id);
            $result = (new UsersLoadTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }
        return $response;   
    }

    /**
    * Creating a new user
    * @url /api/user/create
    * @method POST
    * @routeName api.user.create
    */
    public function create(UsersCreateRequest $request, UsersCreateUseCase $useCase)
    {
        try {
            $usersCreateDTO = (new UsersCreateDTOFactory())->create($request);

            $useCaseResult = $useCase->execute($usersCreateDTO);
            $result = (new DefaultCreatedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
    * Save a data of the User
    * @url /api/user/save
    * @method POST
    * @routeName api.user.save
    * @param UsersSaveRequest $request
    * @param UsersSaveUseCase $useCase
    * @param int $id
    */
    public function save(UsersSaveRequest $request, UsersSaveUseCase $useCase, int $id)
    {
        try {
            $usersSaveDTO = (new UsersSaveDTOFactory())->create($request);

            $useCase->execute($id, $usersSaveDTO);
            $result = (new DefaultSavedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
    * Load all access groups
    * @url /api/user/access-groups
    * @method GET
    * @routeName api.user.access-groups
    * @param UsersAccessGroupsUseCase $useCase
    */
    public function accessGroups(UsersAccessGroupsUseCase $useCase)
    {
        try {
            $useCaseResult = $useCase->execute();
            $result = (new UsersAccessGroupsTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }
}
