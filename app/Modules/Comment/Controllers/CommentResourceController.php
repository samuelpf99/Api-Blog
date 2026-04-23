<?php

namespace App\Modules\Comment\Controllers;

use App\Modules\Comment\Repositories\CommentRepository;
use App\Modules\Comment\Requests\CommentCreateRequest;
use App\Modules\Comment\Requests\CommentDeleteRequest;
use App\Modules\Comment\Requests\CommentGetAllRequest;
use App\Modules\Comment\Requests\CommentGetRequest;
use App\Modules\Comment\Requests\CommentUpdateRequest;
use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;

class CommentResourceController extends BaseController
{

    public function __construct(protected CommentRepository $commentRepository) {}

    public function get(CommentGetRequest $request)
    {

        $dto = $request->toDto();
        return HttpResponseHelper::success(message: 'Comment found successfully', data: $this->commentRepository->get($dto));
    }

    public function getAll(CommentGetAllRequest $request)
    {

        $dto = $request->toDto();
        return HttpResponseHelper::success(message: 'Comments retrieved successfully', data: $this->commentRepository->getAll($dto));
    }

    public function create(CommentCreateRequest $request)
    {
        $dto = $request->toDto();
        $this->commentRepository->create($dto);
        return HttpResponseHelper::success(message: 'Comment created successfully');
    }

    public function delete(CommentDeleteRequest $request)
    {
        $dto = $request->toDto();
        $this->commentRepository->delete($dto);
        return HttpResponseHelper::success(message: 'Comment deleted successfully');
    }

    public function update(CommentUpdateRequest $request)
    {
        $dto = $request->toDto();
        return HttpResponseHelper::success(message: 'Comment updated successfully', data: $this->commentRepository->update($dto));
    }
}
