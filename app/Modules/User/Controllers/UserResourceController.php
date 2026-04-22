<?php

namespace App\Modules\User\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Shared\Base\BaseFormRequest;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use App\Modules\User\Repositories\UserRepository;
use App\Modules\User\Requests\UserCreateRequest;
use App\Modules\User\Requests\UserDeleteRequest;
use App\Modules\User\Requests\UserGetAllRequest;
use App\Modules\User\Requests\UserGetRequest;
use App\Modules\User\Requests\UserUpdateRequest;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum')]
class UserResourceController extends Controller
{

    public function __construct(protected UserRepository $userRepository) {}

    public function get(UserGetRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, 'get', $dto->id);
        return HttpResponseHelper::success(message: 'User found successfully', data: $this->userRepository->get($dto));
    }

    public function getAll(UserGetAllRequest $request)
    {

        $dto = $request->toDto();
        $this->checkIfUserCan($request, 'getAll');
        return HttpResponseHelper::success(message: 'Users retrieved successfully', data: $this->userRepository->getAll($dto));
    }

    public function create(UserCreateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, 'create');
        $this->userRepository->create($dto);
        return HttpResponseHelper::success(message: 'User created successfully');
    }
    public function update(UserUpdateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, 'update', $dto->id);
        return HttpResponseHelper::success(message: 'User updated successfully', data: $this->userRepository->update($dto));
    }

    public function delete(UserDeleteRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, 'delete', $dto->id);
        $this->userRepository->delete($dto);
        return HttpResponseHelper::success(message: 'User deleted successfully');
    }
    public function checkIfUserCan(BaseFormRequest $request, $ability, $data = null)
    {
        if ($request->user()->cannot($ability, $data)) {
            abort(403);
        }
    }
}
