<?php

namespace App\Modules\User\Controller;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\User\Repositories\UserRepository;
use App\Modules\User\Requests\UserGetRequest;


class UserController extends Controller
{
    protected $userRepository;
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }
    public function get(UserGetRequest $request, UserRepository $repository)
    {

        $dto = new BaseDto($request->validated());
        return $this->userRepository->get($dto);
    }
}
