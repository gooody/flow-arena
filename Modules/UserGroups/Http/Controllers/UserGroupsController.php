<?php

namespace Modules\UserGroups\Http\Controllers;

use App\Common\Base\Http\Controllers\Controller;
use Modules\UserGroups\UseCases\UserGroupsListUseCase;
use Modules\UserGroups\Data\Transformers\UserGroupsListTransformer;
use Modules\UserGroups\UseCases\UserGroupsLoadUseCase;
use Modules\UserGroups\Data\Transformers\UserGroupsLoadTransformer;
use Modules\UserGroups\Http\Requests\UserGroupsSaveRequest;
use Modules\UserGroups\Data\Factories\UserGroupsSaveDTOFactory;
use Modules\UserGroups\UseCases\UserGroupsSaveUseCase;
use Modules\UserGroups\UseCases\UserGroupsAvailableAddOnsUseCase;
use Modules\UserGroups\Data\Transformers\UserGroupsAvailableAddOnsTransformer;
use Modules\UserGroups\UseCases\UserGroupsAvailableServersUseCase;
use Modules\UserGroups\Data\Transformers\UserGroupsAvailableServersTransformer;
use Modules\UserGroups\UseCases\UserGroupsAdminPanelPermissionsUseCase;
use Modules\UserGroups\Data\Transformers\UserGroupsAdminPanelPermissionsTransformer;
use Modules\UserGroups\Http\Requests\UserGroupsCreateRequest;
use Modules\UserGroups\Data\Factories\UserGroupsCreateDTOFactory;
use Modules\UserGroups\UseCases\UserGroupsCreateUseCase;
use App\Common\Base\Transformers\DefaultSavedTransformer;
use App\Common\Base\Transformers\DefaultCreatedTransformer;

class UserGroupsController extends Controller
{
    /**
    * Load a listing of user groups
    * @url /api/user/group/list
    * @method GET
    * @routeName api.user.group.list
    */
    public function list(UserGroupsListUseCase $useCase)
    {
        try {
            $useCaseResult = $useCase->execute();
            $result = (new UserGroupsListTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }


    /**
    * Load a user group
    * @url /api/user/group/load/{id}
    * @method GET
    * @routeName api.user.group.load
    * @param int $id
    */
    public function load(UserGroupsLoadUseCase $useCase, int $id)
    {
        try {
            $useCaseResult = $useCase->execute($id);
            $result = (new UserGroupsLoadTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
    * Creating a new user group
    * @url /api/user/group/create
    * @method POST
    * @routeName api.user-group.create
    * @param 
    */
    public function create(UserGroupsCreateRequest $request, UserGroupsCreateUseCase $useCase)
    {
        try {
            $userGroupsCreateDTO = (new UserGroupsCreateDTOFactory())->create($request);

            $useCaseResult = $useCase->execute($userGroupsCreateDTO);
            $result = (new DefaultCreatedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }


    /**
    * Save a user group 
    * @url /api/user/group/save/{id}
    * @method POST
    * @routeName api.user.group.save
    * @param UserGroupsSaveRequest $request
    * @param UserGroupsSaveUseCase $useCase
    * @param int $id
    */
    public function save(UserGroupsSaveRequest $request, UserGroupsSaveUseCase $useCase, int $id)
    {
        try {
            $userGroupsSaveDTO = (new UserGroupsSaveDTOFactory())->create($request);

            $useCase->execute($id, $userGroupsSaveDTO);
            $result = (new DefaultSavedTransformer())->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
    * Load a listing of available AddOns
    * @url /api/user/group/available-add-ons
    * @method GET
    * @routeName api.user.group.available-add-ons
    */
    public function availableAddOns(UserGroupsAvailableAddOnsUseCase $useCase)
    {
        try {
            $useCaseResult = $useCase->execute();
            $result = (new UserGroupsAvailableAddOnsTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
     * for the future
     * 
     * 
    * Load a listing of available servers
    * @url /api/user/group/available-servers
    * @method GET
    * @routeName api.user.group.available-servers
    */
    public function availableServers(UserGroupsAvailableServersUseCase $useCase)
    {
        try {
            $useCaseResult = $useCase->execute();
            $result = (new UserGroupsAvailableServersTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

    /**
    * Load a listing of all adminpanel permissions
    * @url /api/user/group/admin-panel-permissions
    * @method GET
    * @routeName api.user.group.admin-panel-permissions
    */
    public function adminPanelPermissions(UserGroupsAdminPanelPermissionsUseCase $useCase)
    {
        try {
            $useCaseResult = $useCase->execute();
            $result = (new UserGroupsAdminPanelPermissionsTransformer($useCaseResult))->jsonResponse();

            return $this->successJsonResponse($result);
        } catch (\Throwable $exception) {
            $response = $this->failureJsonResponse($exception->getMessage());
        }

        return $response;
    }

}
