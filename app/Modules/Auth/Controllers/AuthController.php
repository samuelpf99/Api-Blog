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
        $result =  $this->authService->register($dto);
        if (!$result->ok) {
            return HttpResponseHelper::error(message: $result->message, status: $result->status);
        }
        return HttpResponseHelper::success(message: $result->message);
    }

    public function login(UserLoginRequest $request)
    {
        $dto = $request->toDto();
        $result = $this->authService->login($dto);
        if (!$result->ok) {
            return HttpResponseHelper::error(message: $result->message, status: $result->status);
        }
        return HttpResponseHelper::success(message: $result->message, data: $result->data);
    }
    public function logout(Request $request)
    {
        $result = $this->authService->logout($request);
        if (!$result->ok) {
            return HttpResponseHelper::error(message: $result->message, status: $result->status);
        }
        return HttpResponseHelper::success(message: $result->message, status: $result->status);
    }
}
