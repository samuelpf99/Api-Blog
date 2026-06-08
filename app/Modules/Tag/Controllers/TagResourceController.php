<?php

namespace App\Modules\Tag\Controllers;

use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use App\Modules\Tag\Gates\TagGates;
use App\Modules\Tag\Repositories\TagRepository;
use App\Modules\Tag\Requests\TagCreateRequest;
use App\Modules\Tag\Requests\TagDeleteRequest;
use App\Modules\Tag\Requests\TagGetAllRequest;
use App\Modules\Tag\Requests\TagGetRequest;
use App\Modules\Tag\Requests\TagUpdateRequest;
use App\Modules\Tag\Resources\TagResource;
use App\Modules\User\Resources\UserResource;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum', except: ['get', 'getAll'])]
class TagResourceController extends BaseController
{
    public function __construct(protected TagRepository $tagRepository) {}

    public function get(TagGetRequest $request)
    {

        $dto = $request->toDto();
        // $this->checkIfUserCan($request, TagGates::GET);
        return new TagResource($this->tagRepository->get($dto));
    }

    public function getAll(TagGetAllRequest $request)
    {

        $dto = $request->toDto();
        // $this->checkIfUserCan($request, TagGates::GET_ALL);
        return TagResource::collection($this->tagRepository->getAll($dto));
    }

    public function create(TagCreateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, TagGates::CREATE);;
        return response(content: new TagResource($this->tagRepository->create($dto)), status: Response::HTTP_CREATED);
    }

    public function update(TagUpdateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, TagGates::UPDATE);
        $this->tagRepository->update($dto);
    }

    public function delete(TagDeleteRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, TagGates::DELETE);
        $this->tagRepository->delete($dto);
    }
}
