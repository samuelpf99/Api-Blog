<?php

namespace App\Modules\Role\Controllers;

use App\Modules\Role\Actions\RoleCreateAction;
use App\Modules\Role\Actions\RoleUpdateAction;
use App\Modules\Role\Gates\RoleGates;
use App\Modules\Role\Repositories\RoleRepository;
use App\Modules\Role\Requests\RoleCreateRequest;
use App\Modules\Role\Requests\RoleDeleteRequest;
use App\Modules\Role\Requests\RoleGetAllRequest;
use App\Modules\Role\Requests\RoleGetRequest;
use App\Modules\Role\Requests\RoleUpdateRequest;
use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum')]
class RoleResourceController extends BaseController
{
    public function __construct(protected RoleRepository $roleRepository, protected RoleCreateAction $roleCreateAction, protected RoleUpdateAction $roleUpdateAction) {}

    public function get(RoleGetRequest $request)
    {
        $dto = $request->toDto();

        $this->checkIfUserCan($request, RoleGates::GET);

        return HttpResponseHelper::success(message: 'Role found successfully', data: $this->roleRepository->get($dto));
    }

    public function getAll(RoleGetAllRequest $request)
    {
        $dto = $request->toDto();

        $this->checkIfUserCan($request, RoleGates::GET_ALL);

        return HttpResponseHelper::success(message: 'Roles retrieved successfully', data: $this->roleRepository->getAll($dto));
    }

    public function create(RoleCreateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, RoleGates::CREATE);

        return HttpResponseHelper::success(message: 'Role created successfully', data: $this->roleCreateAction->execute($dto), status: Response::HTTP_CREATED);
    }

    public function update(RoleUpdateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, RoleGates::UPDATE);
        $this->roleUpdateAction->execute($dto);

        return HttpResponseHelper::success(message: 'Role updated successfully');
    }

    public function delete(RoleDeleteRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, RoleGates::DELETE);
        $this->roleRepository->delete($dto);

        return HttpResponseHelper::success(message: 'Role deleted successfully');
    }
}
