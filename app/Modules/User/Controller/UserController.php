<?php

namespace App\Modules\User\Controller;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use App\Modules\User\Exceptions\UserRepositoryException;
use App\Modules\User\Repositories\UserRepository;
use App\Modules\User\Requests\UserGetAllRequest;
use App\Modules\User\Requests\UserGetRequest;
use Error;
use Illuminate\Support\Facades\Http;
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
            return HttpResponseHelper::success(message: 'User found successfully', data: [$this->userRepository->get($dto)]);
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
            return HttpResponseHelper::success(message: 'Users retrieved successfully', data: [$this->userRepository->getAll($dto)]);
        } catch (UserRepositoryException $e) {
            Log::error($e->getMessageToLog());
            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);
            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }
}
