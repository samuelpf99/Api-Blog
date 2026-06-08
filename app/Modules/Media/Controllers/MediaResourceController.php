<?php

namespace App\Modules\Media\Controllers;

use App\Modules\Media\Action\MediaCreateAction;
use App\Modules\Media\Action\MediaDeleteAction;
use App\Modules\Media\Gates\MediaGates;
use App\Modules\Media\Repositories\MediaRepository;
use App\Modules\Media\Requests\MediaCreateRequest;
use App\Modules\Media\Requests\MediaDeleteRequest;
use App\Modules\Media\Requests\MediaGetAllRequest;
use App\Modules\Media\Requests\MediaGetRequest;
use App\Modules\Media\Requests\MediaUpdateRequest;
use App\Modules\Media\Resources\MediaResource;
use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum', except: ['get', 'getAll'])]
class MediaResourceController extends BaseController
{
    public function __construct(
        protected MediaRepository $mediaRepository,
        protected MediaCreateAction $mediaCreateAction,
        protected MediaDeleteAction $mediaDeleteAction
    ) {}

    public function get(MediaGetRequest $request)
    {

        $dto = $request->toDto();

        // $this->checkIfUserCan($request, MediaGates::GET, $dto->_ownerId);
        return new MediaResource($this->mediaRepository->get($dto));
    }

    public function getAll(MediaGetAllRequest $request)
    {

        $dto = $request->toDto();

        // $this->checkIfUserCan($request, MediaGates::GET_ALL);
        return MediaResource::collection($this->mediaRepository->getAll($dto));
    }

    public function create(MediaCreateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, MediaGates::CREATE);
        return response(content: new MediaResource($this->mediaCreateAction->execute($dto)), status: Response::HTTP_CREATED);
    }

    public function update(MediaUpdateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, MediaGates::UPDATE, $dto->_ownerId);
        $this->mediaRepository->update($dto);
    }

    public function delete(MediaDeleteRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, MediaGates::DELETE, $dto->_ownerId);
        $this->mediaDeleteAction->execute($dto);
    }
}
