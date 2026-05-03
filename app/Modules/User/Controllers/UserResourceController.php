<?php

namespace App\Modules\User\Controllers;

use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use App\Modules\User\Gates\UserGates;
use App\Modules\User\Repositories\UserRepository;
use App\Modules\User\Requests\UserCreateRequest;
use App\Modules\User\Requests\UserDeleteRequest;
use App\Modules\User\Requests\UserGetAllRequest;
use App\Modules\User\Requests\UserGetRequest;
use App\Modules\User\Requests\UserUpdateRequest;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum')]
class UserResourceController extends BaseController
{
    public function __construct(protected UserRepository $userRepository) {}

    public function get(UserGetRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, UserGates::GET, $dto->id);

        return HttpResponseHelper::success(message: 'User found successfully', data: $this->userRepository->get($dto));
    }

    public function getAll(UserGetAllRequest $request)
    {

        $dto = $request->toDto();
        $this->checkIfUserCan($request, UserGates::GET_ALL);

        return HttpResponseHelper::success(message: 'Users retrieved successfully', data: $this->userRepository->getAll($dto));
    }

    public function create(UserCreateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, UserGates::CREATE);

        return HttpResponseHelper::success(message: 'User created successfully', data: $this->userRepository->create($dto), status: Response::HTTP_CREATED);
    }

    public function update(UserUpdateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, UserGates::UPDATE, $dto->id);
        $this->userRepository->update($dto);

        return HttpResponseHelper::success(message: 'User updated successfully');
    }

    public function delete(UserDeleteRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, UserGates::DELETE, $dto->id);
        $this->userRepository->delete($dto);

        return HttpResponseHelper::success(message: 'User deleted successfully');
    }
}
