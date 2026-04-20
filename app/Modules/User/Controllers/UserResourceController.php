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
        $this->checkIfUserCan($request, 'get');
        $dto = $request->toDto();
        return HttpResponseHelper::success(message: 'User found successfully', data: $this->userRepository->get($dto));
    }

    public function getAll(UserGetAllRequest $request)
    {

        $this->checkIfUserCan($request, 'getAll', User::class);
        $dto = $request->toDto();
        return HttpResponseHelper::success(message: 'Users retrieved successfully', data: $this->userRepository->getAll($dto));
    }

    public function create(UserCreateRequest $request)
    {
        $this->checkIfUserCan($request, 'create');
        $dto = $request->toDto();
        $this->userRepository->create($dto);
        return HttpResponseHelper::success(message: 'User created successfully');
    }

    public function delete(UserDeleteRequest $request)
    {
        $this->checkIfUserCan($request, 'delete');
        $dto = $request->toDto();
        $this->userRepository->delete($dto);
        return HttpResponseHelper::success(message: 'User deleted successfully');
    }

    public function update(UserUpdateRequest $request)
    {
        $this->checkIfUserCan($request, 'update');
        $dto = $request->toDto();
        return HttpResponseHelper::success(message: 'User updated successfully', data: $this->userRepository->update($dto));
    }

    public function checkIfUserCan(BaseFormRequest $request, $ability, $model = null)
    {
        if ($request->user()->cannot($ability, $model)) {
            abort(403);
        }
    }
}
