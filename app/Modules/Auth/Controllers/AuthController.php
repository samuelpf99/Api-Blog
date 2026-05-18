<?php

namespace App\Modules\Auth\Controllers;

use App\Modules\Auth\Actions\UserLoginAction;
use App\Modules\Auth\Actions\UserLogoutAction;
use App\Modules\Auth\Actions\UserRegisterAction;
use App\Modules\Auth\Gates\AuthGates;
use App\Modules\Auth\Requests\UserLoginRequest;
use App\Modules\Auth\Requests\UserRegisterRequest;
use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum', except: ['login', 'registerMember'])]
class AuthController extends BaseController
{
    public function __construct(
        protected UserLoginAction $userLoginAction,
        protected UserLogoutAction $userLogoutAction,
        protected UserRegisterAction $userRegisterAction
    ) {}

    public function register(UserRegisterRequest $request)
    {

        $dto = $request->toDto();
        $this->checkIfUserCan($request, AuthGates::REGISTER);
        $result = $this->userRegisterAction->execute($dto);

        return HttpResponseHelper::success(message: 'User registered successfully', status: Response::HTTP_CREATED);
    }

    public function registerMember(UserRegisterRequest $request)
    {

        $dto = $request->toDto();
        $result = $this->userRegisterAction->execute($dto);

        return HttpResponseHelper::success(message: 'User registered successfully', status: Response::HTTP_CREATED);
    }

    public function login(UserLoginRequest $request)
    {
        $dto = $request->toDto();
        $result = $this->userLoginAction->execute($dto);

        return HttpResponseHelper::success(message: 'User logged success', data: $result);
    }

    public function logout(Request $request)
    {
        $this->userLogoutAction->execute($request);

        return HttpResponseHelper::success(message: 'User logged out successfully');
    }
}
