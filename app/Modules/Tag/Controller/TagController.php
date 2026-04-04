<?php

namespace App\Modules\Tag\Controller;

use App\Http\Controllers\Controller;
use App\Modules\Tag\Exceptions\TagRepositoryException;
use App\Modules\Tag\Repositories\TagRepository;
use App\Modules\Tag\Requests\TagCreateRequest;
use App\Modules\Tag\Requests\TagDeleteRequest;
use App\Modules\Tag\Requests\TagGetAllRequest;
use App\Modules\Tag\Requests\TagGetRequest;
use App\Modules\Tag\Requests\TagUpdateRequest;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Support\Facades\Log;

class TagController extends Controller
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

            return HttpResponseHelper::success(message: 'Tag found successfully', data: ['tag' => $this->tagRepository->get($dto)]);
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

            return HttpResponseHelper::success(message: 'Tags retrieved successfully', data: ['tags' => $this->tagRepository->getAll($dto)]);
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
            return HttpResponseHelper::success(message: 'Tag created successfully', data: []);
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

            return HttpResponseHelper::success(message: 'Tag deleted successfully', data: []);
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

            return HttpResponseHelper::success(message: 'Tag updated successfully', data: [$this->tagRepository->update($dto)]);
        } catch (TagRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }
}
