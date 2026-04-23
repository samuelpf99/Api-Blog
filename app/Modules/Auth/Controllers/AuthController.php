<?php

namespace App\Modules\Auth\Controllers;

use App\Modules\Auth\Requests\UserLoginRequest;
use App\Modules\Auth\Requests\UserRegisterRequest;
use App\Modules\Auth\Services\AuthService;
use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum', except: ['login'])]
class AuthController extends BaseController
{
    public function __construct(protected AuthService $authService) {}

    public function register(UserRegisterRequest $request)
    {

        $dto = $request->toDto();
        $registered =  $this->authService->register($dto);
        if ($registered['success']) {
            return HttpResponseHelper::success(message: 'User registered successfully');
        }
        return HttpResponseHelper::error(message: 'An error ocurred while registering user');
    }

    public function login(UserLoginRequest $request)
    {
        $dto = $request->toDto();
        $result = $this->authService->login($dto);
        if (!$result['success']) {
            return HttpResponseHelper::error(message: $result['message']);
        }
        return HttpResponseHelper::success(message: 'User logged successfully', data: $result['data']);
    }
    public function logout(Request $request)
    {
        $result = $this->authService->logout($request);
        if (!$result['success']) {
            return HttpResponseHelper::error(message: $result['message']);
        }
        return HttpResponseHelper::success(message: 'User logged out successfully');
    }
}
