<?php

namespace App\Modules\Permission\Controllers;

use App\Modules\Permission\Gates\PermissionGates;
use App\Modules\Permission\Repositories\PermissionRepository;
use App\Modules\Permission\Requests\PermissionCreateRequest;
use App\Modules\Permission\Requests\PermissionDeleteRequest;
use App\Modules\Permission\Requests\PermissionGetAllRequest;
use App\Modules\Permission\Requests\PermissionGetRequest;
use App\Modules\Permission\Requests\PermissionUpdateRequest;
use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum')]
class PermissionResourceController extends BaseController
{
    public function __construct(protected PermissionRepository $permissionRepository) {}

    public function get(PermissionGetRequest $request)
    {
        $dto = $request->toDto();

        $this->checkIfUserCan($request, PermissionGates::GET);
        return HttpResponseHelper::success(message: 'Permission found successfully', data: $this->permissionRepository->get($dto));
    }

    public function getAll(PermissionGetAllRequest $request)
    {
        $dto = $request->toDto();

        $this->checkIfUserCan($request, PermissionGates::GET_ALL);
        return HttpResponseHelper::success(message: 'Categories retrieved successfully', data: $this->permissionRepository->getAll($dto));
    }

}
