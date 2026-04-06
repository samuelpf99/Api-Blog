<?php

namespace App\Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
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
}
