<?php

namespace App\Modules\Post\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Post\Exceptions\PostRepositoryException;
use App\Modules\Post\Repositories\PostRepository;
use App\Modules\Post\Requests\PostCreateRequest;
use App\Modules\Post\Requests\PostDeleteRequest;
use App\Modules\Post\Requests\PostGetAllRequest;
use App\Modules\Post\Requests\PostGetRequest;
use App\Modules\Post\Requests\PostUpdateRequest;
use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Support\Facades\Log;

class PostResourceController extends Controller
{

    public function __construct(protected PostRepository $postRepository)
    {
    }

    public function get(PostGetRequest $request)
    {

        try {
            $dto = $request->toDto();

            return HttpResponseHelper::success(message: 'Post found successfully', data: $this->postRepository->get($dto));
        } catch (LogExceptionInterface $e) {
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

            return HttpResponseHelper::success(message: 'Posts retrieved successfully', data: $this->postRepository->getAll($dto));
        } catch (LogExceptionInterface $e) {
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
        } catch (LogExceptionInterface $e) {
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
            $this->postRepository->delete($dto);
            return HttpResponseHelper::success(message: 'Post deleted successfully');
        } catch (LogExceptionInterface $e) {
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

            return HttpResponseHelper::success(message: 'Post updated successfully', data: $this->postRepository->update($dto));
        } catch (LogExceptionInterface $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }
}
