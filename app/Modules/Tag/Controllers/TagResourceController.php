<?php

namespace App\Modules\Tag\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use App\Modules\Tag\Exceptions\TagRepositoryException;
use App\Modules\Tag\Repositories\TagRepository;
use App\Modules\Tag\Requests\TagCreateRequest;
use App\Modules\Tag\Requests\TagDeleteRequest;
use App\Modules\Tag\Requests\TagGetAllRequest;
use App\Modules\Tag\Requests\TagGetRequest;
use App\Modules\Tag\Requests\TagUpdateRequest;
use Illuminate\Support\Facades\Log;

class TagResourceController extends Controller
{
    protected $tagRepository;

    public function __construct(TagRepository $tagRepository)
    {
        $this->tagRepository = $tagRepository;
    }

    public function get(TagGetRequest $request)
    {

        try {
            $dto = $request->toDto();

            return HttpResponseHelper::success(message: 'Tag found successfully', data: $this->tagRepository->get($dto));
        } catch (TagRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function getAll(TagGetAllRequest $request)
    {

        try {
            $dto = $request->toDto();

            return HttpResponseHelper::success(message: 'Tags retrieved successfully', data: $this->tagRepository->getAll($dto));
        } catch (TagRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function create(TagCreateRequest $request)
    {
        try {
            $dto = $request->toDto();
            $this->tagRepository->create($dto);

            return HttpResponseHelper::success(message: 'Tag created successfully');
        } catch (TagRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function delete(TagDeleteRequest $request)
    {
        try {
            $dto = $request->toDto();
            $this->tagRepository->delete($dto);
            return HttpResponseHelper::success(message: 'Tag deleted successfully');
        } catch (TagRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function update(TagUpdateRequest $request)
    {
        try {
            $dto = $request->toDto();

            return HttpResponseHelper::success(message: 'Tag updated successfully', data: $this->tagRepository->update($dto));
        } catch (TagRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }
}
