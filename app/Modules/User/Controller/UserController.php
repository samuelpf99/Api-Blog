<?php

namespace App\Modules\User\Controller;

use App\Http\Controllers\Controller;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use App\Modules\User\Exceptions\UserRepositoryException;
use App\Modules\User\Repositories\UserRepository;
use App\Modules\User\Requests\UserCreateRequest;
use App\Modules\User\Requests\UserDeleteRequest;
use App\Modules\User\Requests\UserGetAllRequest;
use App\Modules\User\Requests\UserGetRequest;
use App\Modules\User\Requests\UserUpdateRequest;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    protected $userRepository;
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    public function get(UserGetRequest $request)
    {

        try {
            $dto = $request->toDto();
            return HttpResponseHelper::success(message: 'User found successfully', data: ['user' => $this->userRepository->get($dto)]);
        } catch (UserRepositoryException $e) {
            Log::error($e->getMessageToLog());
            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);
            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function getAll(UserGetAllRequest $request)
    {

        try {
            $dto = $request->toDto();
            return HttpResponseHelper::success(message: 'Users retrieved successfully', data: ['users' => $this->userRepository->getAll($dto)]);
        } catch (UserRepositoryException $e) {
            Log::error($e->getMessageToLog());
            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);
            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function create(UserCreateRequest $request)
    {
        try {
            $dto = $request->toDto();
            return HttpResponseHelper::success(message: 'User created successfully', data: ['created' => $this->userRepository->create($dto)]);
        } catch (UserRepositoryException $e) {
            Log::error($e->getMessageToLog());
            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);
            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function delete(UserDeleteRequest $request)
    {
        try {
            $dto = $request->toDto();
            return HttpResponseHelper::success(message: 'User deleted successfully', data: ['deleted' => $this->userRepository->delete($dto)]);
        } catch (UserRepositoryException $e) {
            Log::error($e->getMessageToLog());
            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);
            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }
    public function update(UserUpdateRequest $request)
    {
        try {
            $dto = $request->toDto();
            return HttpResponseHelper::success(message: 'User updated successfully', data: [$this->userRepository->update($dto)]);
        } catch (UserRepositoryException $e) {
            Log::error($e->getMessageToLog());
            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);
            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }
}
