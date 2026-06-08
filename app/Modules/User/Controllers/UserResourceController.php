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
use App\Modules\User\Resources\UserResource;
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
        return new UserResource($this->userRepository->get($dto));
    }

    public function getAll(UserGetAllRequest $request)
    {

        $dto = $request->toDto();
        $this->checkIfUserCan($request, UserGates::GET_ALL);
        return UserResource::collection($this->userRepository->getAll($dto));
    }

    public function create(UserCreateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, UserGates::CREATE);
        $this->userRepository->create($dto);
        return response(new UserResource($this->userRepository->create($dto)), status: Response::HTTP_CREATED);
    }

    public function update(UserUpdateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, UserGates::UPDATE, $dto->id);
        $this->userRepository->update($dto);
    }

    public function delete(UserDeleteRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, UserGates::DELETE, $dto->id);
        $this->userRepository->delete($dto);
    }
}
