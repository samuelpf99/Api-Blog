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
use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;

// #[Middleware('auth:sanctum', except: ['get', 'getAll'])]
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

        // $this->checkIfUserCan($request, MediaGates::GET, $dto->_authorId);
        return HttpResponseHelper::success(message: 'Media found successfully', data: $this->mediaRepository->get($dto));
    }

    public function getAll(MediaGetAllRequest $request)
    {

        $dto = $request->toDto();

        // $this->checkIfUserCan($request, MediaGates::GET_ALL);
        return HttpResponseHelper::success(message: 'Medias retrieved successfully', data: $this->mediaRepository->getAll($dto));
    }

    public function create(MediaCreateRequest $request)
    {
        $dto = $request->toDto();
        // $this->checkIfUserCan($request, MediaGates::CREATE);

        return HttpResponseHelper::success(message: 'Media created successfully', data: $this->mediaCreateAction->execute($dto), status: Response::HTTP_CREATED);
    }

    public function update(MediaUpdateRequest $request)
    {
        $dto = $request->toDto();
        // $this->checkIfUserCan($request, MediaGates::UPDATE, $dto->_authorId);
        $this->mediaRepository->update($dto);

        return HttpResponseHelper::success(message: 'Media updated successfully');
    }

    public function delete(MediaDeleteRequest $request)
    {
        $dto = $request->toDto();
        // $this->checkIfUserCan($request, MediaGates::DELETE, $dto->_authorId);
        $this->mediaDeleteAction->execute($dto);

        return HttpResponseHelper::success(message: 'Media deleted successfully');
    }
}
