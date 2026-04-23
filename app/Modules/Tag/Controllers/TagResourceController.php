<?php

namespace App\Modules\Tag\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use App\Modules\Tag\Exceptions\TagRepositoryException;
use App\Modules\Tag\Repositories\TagRepository;
use App\Modules\Tag\Requests\TagCreateRequest;
use App\Modules\Tag\Requests\TagDeleteRequest;
use App\Modules\Tag\Requests\TagGetAllRequest;
use App\Modules\Tag\Requests\TagGetRequest;
use App\Modules\Tag\Requests\TagUpdateRequest;
use Illuminate\Support\Facades\Log;

class TagResourceController extends BaseController
{

    public function __construct(protected TagRepository $tagRepository) {}

    public function get(TagGetRequest $request)
    {

        $dto = $request->toDto();
        return HttpResponseHelper::success(message: 'Tag found successfully', data: $this->tagRepository->get($dto));
    }

    public function getAll(TagGetAllRequest $request)
    {

        $dto = $request->toDto();
        return HttpResponseHelper::success(message: 'Tags retrieved successfully', data: $this->tagRepository->getAll($dto));
    }

    public function create(TagCreateRequest $request)
    {
        $dto = $request->toDto();
        $this->tagRepository->create($dto);
        return HttpResponseHelper::success(message: 'Tag created successfully');
    }

    public function delete(TagDeleteRequest $request)
    {
        $dto = $request->toDto();
        $this->tagRepository->delete($dto);
        return HttpResponseHelper::success(message: 'Tag deleted successfully');
    }

    public function update(TagUpdateRequest $request)
    {
        $dto = $request->toDto();
        return HttpResponseHelper::success(message: 'Tag updated successfully', data: $this->tagRepository->update($dto));
    }
}
