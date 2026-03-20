<?php

namespace App\Modules\User\Controller;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Shared\Base\BaseDto;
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
            return response(['success' => true, 'message' => 'User found successfully', 'user' => $this->userRepository->get($dto)], 200);
        } catch (UserRepositoryException $e) {
            Log::error($e->getMessageToLog());
            return response(['success' => false, 'message' => 'An server error ocurred'], 500);
        } catch (\Throwable $e) {
            Log::error($e);
            return response(['success' => false, 'message' => 'An server error ocurred'], 500);
        }
    }

    public function getAll(UserGetAllRequest $request)
    {

        try {
            $dto = $request->toDto();
            return response(['success' => true, 'message' => 'Users retrieved successfully', 'users' => $this->userRepository->getAll($dto)], 200);
        } catch (UserRepositoryException $e) {
            Log::error($e->getMessageToLog());
            return response(['success' => false, 'message' => 'An server error ocurred'], 500);
        } catch (\Throwable $e) {
            Log::error($e);
            return response(['success' => false, 'message' => 'An server error ocurred'], 500);
        }
    }

}
