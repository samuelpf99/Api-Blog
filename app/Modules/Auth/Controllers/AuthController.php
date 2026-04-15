<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Requests\UserLoginRequest;
use App\Modules\Auth\Requests\UserRegisterRequest;
use App\Modules\Auth\Services\AuthService;
use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    public function register(UserRegisterRequest $request)
    {

        try {
            $dto = $request->toDto();
            $this->authService->register($dto);
            return HttpResponseHelper::success(message: 'User registered successfully');
        } catch (LogExceptionInterface $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function login(UserLoginRequest $request)
    {
        try {
            $dto = $request->toDto();
            $result = $this->authService->login($dto);
            if (!$result['success']) {
                return HttpResponseHelper::error(message: $result['message']);
            }
            return HttpResponseHelper::success(message: 'User logged successfully', data: $result['data']);
        } catch (LogExceptionInterface $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);
          
            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }
    //   public function logout(Request $request)
    // {
    //     // Revocar el token actual del usuario autenticado
    //     $request->user()->currentAccessToken()->delete();

    //     return response()->json(['message' => 'Sesión cerrada correctamente.']);
    // }
}
