<?php

namespace App\Modules\Comment\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Comment\Exceptions\CommentRepositoryException;
use App\Modules\Comment\Repositories\CommentRepository;
use App\Modules\Comment\Requests\CommentCreateRequest;
use App\Modules\Comment\Requests\CommentDeleteRequest;
use App\Modules\Comment\Requests\CommentGetAllRequest;
use App\Modules\Comment\Requests\CommentGetRequest;
use App\Modules\Comment\Requests\CommentUpdateRequest;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Support\Facades\Log;

class CommentResourceController extends Controller
{
    protected $commentRepository;

    public function __construct(CommentRepository $commentRepository)
    {
        $this->commentRepository = $commentRepository;
    }

    public function get(CommentGetRequest $request)
    {

        try {
            $dto = $request->toDto();

            return HttpResponseHelper::success(message: 'Comment found successfully', data: $this->commentRepository->get($dto));
        } catch (CommentRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function getAll(CommentGetAllRequest $request)
    {

        try {
            $dto = $request->toDto();

            return HttpResponseHelper::success(message: 'Comments retrieved successfully', data: $this->commentRepository->getAll($dto));
        } catch (CommentRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function create(CommentCreateRequest $request)
    {
        try {
            $dto = $request->toDto();
            $this->commentRepository->create($dto);

            return HttpResponseHelper::success(message: 'Comment created successfully');
        } catch (CommentRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function delete(CommentDeleteRequest $request)
    {
        try {
            $dto = $request->toDto();
            $this->commentRepository->delete($dto);
            return HttpResponseHelper::success(message: 'Comment deleted successfully');
        } catch (CommentRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }

    public function update(CommentUpdateRequest $request)
    {
        try {
            $dto = $request->toDto();

            return HttpResponseHelper::success(message: 'Comment updated successfully', data: $this->commentRepository->update($dto));
        } catch (CommentRepositoryException $e) {
            Log::error($e->getMessageToLog());

            return HttpResponseHelper::error(message: 'An server error ocurred');
        } catch (\Throwable $e) {
            Log::error($e);

            return HttpResponseHelper::error(message: 'An server error ocurred');
        }
    }
}
