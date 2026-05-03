<?php

namespace App\Modules\Post\Controllers;

use App\Modules\Post\Gates\PostGates;
use App\Modules\Post\Repositories\PostRepository;
use App\Modules\Post\Requests\PostCreateRequest;
use App\Modules\Post\Requests\PostDeleteRequest;
use App\Modules\Post\Requests\PostGetAllRequest;
use App\Modules\Post\Requests\PostGetRequest;
use App\Modules\Post\Requests\PostUpdateRequest;
use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum', except: ['get', 'getAll'])]
class PostResourceController extends BaseController
{
    public function __construct(protected PostRepository $postRepository) {}

    public function get(PostGetRequest $request)
    {

        $dto = $request->toDto();

        // $this->checkIfUserCan($request, PostGates::GET, $dto->_authorId);
        return HttpResponseHelper::success(message: 'Post found successfully', data: $this->postRepository->get($dto));
    }

    public function getAll(PostGetAllRequest $request)
    {

        $dto = $request->toDto();

        // $this->checkIfUserCan($request, PostGates::GET_ALL);
        return HttpResponseHelper::success(message: 'Posts retrieved successfully', data: $this->postRepository->getAll($dto));
    }

    public function create(PostCreateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, PostGates::CREATE);

        return HttpResponseHelper::success(message: 'Post created successfully', data: $this->postRepository->create($dto), status: Response::HTTP_CREATED);
    }

    public function update(PostUpdateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, PostGates::UPDATE, $dto->_authorId);
        $this->postRepository->update($dto);

        return HttpResponseHelper::success(message: 'Post updated successfully');
    }

    public function delete(PostDeleteRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, PostGates::DELETE, $dto->_authorId);
        $this->postRepository->delete($dto);

        return HttpResponseHelper::success(message: 'Post deleted successfully');
    }
}
