<?php

namespace App\Modules\PostReaction\Controllers;

use App\Modules\Post\Repositories\PostReactionRepository;
use App\Modules\Post\Requests\PostCreateRequest;
use App\Modules\Post\Requests\PostDeleteRequest;
use App\Modules\Post\Requests\PostGetAllRequest;
use App\Modules\Post\Requests\PostGetRequest;
use App\Modules\Post\Requests\PostUpdateRequest;
use App\Modules\PostReaction\Gates\PostReactionGates;
use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum', except: ['get', 'getAll'])]
class PostReactionResourceController extends BaseController
{
    public function __construct(protected PostReactionRepository $postReactionRepository) {}

    public function get(PostGetRequest $request)
    {

        $dto = $request->toDto();

        // $this->checkIfUserCan($request, PostReactionGates::GET, $dto->_authorId);
        return HttpResponseHelper::success(message: 'PostReaction found successfully', data: $this->postReactionRepository->get($dto));
    }

    public function getAll(PostGetAllRequest $request)
    {

        $dto = $request->toDto();

        // $this->checkIfUserCan($request, PostReactionGates::GET_ALL);
        return HttpResponseHelper::success(message: 'PostReaction retrieved successfully', data: $this->postReactionRepository->getAll($dto));
    }

    public function create(PostCreateRequest $request)
    {
        $dto = $request->toDto();
        // $this->checkIfUserCan($request, PostReactionGates::CREATE);

        return HttpResponseHelper::success(message: 'PostReaction created successfully', data: $this->postReactionRepository->create($dto), status: Response::HTTP_CREATED);
    }

    public function update(PostUpdateRequest $request)
    {
        $dto = $request->toDto();
        // $this->checkIfUserCan($request, PostReactionGates::UPDATE, $dto->authorId);

        return HttpResponseHelper::success(message: 'PostReaction updated successfully', data: $this->postReactionRepository->update($dto));
    }

    public function delete(PostDeleteRequest $request)
    {
        $dto = $request->toDto();
        // $this->checkIfUserCan($request, PostReactionGates::DELETE, $dto->_authorId);
        $this->postReactionRepository->delete($dto);

        return HttpResponseHelper::success(message: 'PostReaction deleted successfully');
    }
}
