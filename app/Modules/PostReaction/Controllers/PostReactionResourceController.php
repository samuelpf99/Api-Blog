<?php

namespace App\Modules\PostReaction\Controllers;

use App\Modules\PostReaction\Gates\PostReactionGates;
use App\Modules\PostReaction\Repositories\PostReactionRepository;
use App\Modules\PostReaction\Requests\PostReactionCreateRequest;
use App\Modules\PostReaction\Requests\PostReactionDeleteRequest;
use App\Modules\PostReaction\Requests\PostReactionGetAllRequest;
use App\Modules\PostReaction\Requests\PostReactionGetRequest;
use App\Modules\PostReaction\Requests\PostReactionUpdateRequest;
use App\Modules\PostReaction\Resources\PostReactionResource;
use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum', except: ['get', 'getAll'])]
class PostReactionResourceController extends BaseController
{
    public function __construct(protected PostReactionRepository $postReactionRepository) {}

    public function get(PostReactionGetRequest $request)
    {

        $dto = $request->toDto();
        // $this->checkIfUserCan($request, PostReactionGates::GET, $dto->_authorId);
        return new PostReactionResource($this->postReactionRepository->get($dto));
    }

    public function getAll(PostReactionGetAllRequest $request)
    {

        $dto = $request->toDto();
        // $this->checkIfUserCan($request, PostReactionGates::GET_ALL);
        return PostReactionResource::collection($this->postReactionRepository->getAll($dto));
    }

    public function create(PostReactionCreateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, PostReactionGates::CREATE);

        return response(content: new PostReactionResource($this->postReactionRepository->create($dto)), status: Response::HTTP_CREATED);
    }

    public function update(PostReactionUpdateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, PostReactionGates::UPDATE, $dto->_authorId);
        $this->postReactionRepository->update($dto);
    }

    public function delete(PostReactionDeleteRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, PostReactionGates::DELETE, $dto->_authorId);
        $this->postReactionRepository->delete($dto);
    }
}
