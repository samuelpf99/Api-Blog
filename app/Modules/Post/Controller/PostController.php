<?php

namespace App\Modules\Post\Controller;

use App\Http\Controllers\Controller;
use App\Modules\Post\Exceptions\PostRepositoryException;
use App\Modules\Post\Repositories\PostRepository;
use App\Modules\Post\Requests\PostCreateRequest;
use App\Modules\Post\Requests\PostDeleteRequest;
use App\Modules\Post\Requests\PostGetAllRequest;
use App\Modules\Post\Requests\PostGetRequest;
use App\Modules\Post\Requests\PostUpdateRequest;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
    protected $postRepository;

    public function __construct(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function get(PostGetRequest $request)
    {

        try {
            $dto = $request->toDto();

            return HttpResponseHelper::success(message: 'Post found successfully', data: ['post' => $this->postRepository->get($dto)]);
        } catch (PostRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function getAll(PostGetAllRequest $request)
    {

        try {
            $dto = $request->toDto();

            return HttpResponseHelper::success(message: 'Posts retrieved successfully', data: ['posts' => $this->postRepository->getAll($dto)]);
        } catch (PostRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function create(PostCreateRequest $request)
    {
        try {
            $dto = $request->toDto();
            $this->postRepository->create($dto);
            return HttpResponseHelper::success(message: 'Post created successfully', data: []);
        } catch (PostRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function delete(PostDeleteRequest $request)
    {
        try {
            $dto = $request->toDto();

            return HttpResponseHelper::success(message: 'Post deleted successfully', data: []);
        } catch (PostRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function update(PostUpdateRequest $request)
    {
        try {
            $dto = $request->toDto();

            return HttpResponseHelper::success(message: 'Post updated successfully', data: [$this->postRepository->update($dto)]);
        } catch (PostRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }
}
