<?php

namespace App\Modules\Comment\Controllers;

use App\Modules\Comment\Gates\CommentGates;
use App\Modules\Comment\Repositories\CommentRepository;
use App\Modules\Comment\Requests\CommentCreateRequest;
use App\Modules\Comment\Requests\CommentDeleteRequest;
use App\Modules\Comment\Requests\CommentGetAllRequest;
use App\Modules\Comment\Requests\CommentGetRequest;
use App\Modules\Comment\Requests\CommentUpdateRequest;
use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum', except: ['get', 'getAll'])]
class CommentResourceController extends BaseController
{
    public function __construct(protected CommentRepository $commentRepository) {}

    public function get(CommentGetRequest $request)
    {

        $dto = $request->toDto();
        // $this->checkIfUserCan($request, CommentGates::GET, $dto->_authorId);

        return HttpResponseHelper::success(message: 'Comment found successfully', data: $this->commentRepository->get($dto));
    }

    public function getAll(CommentGetAllRequest $request)
    {

        $dto = $request->toDto();
        // $this->checkIfUserCan($request, CommentGates::GET_ALL);

        return HttpResponseHelper::success(message: 'Comments retrieved successfully', data: $this->commentRepository->getAll($dto));
    }

    public function create(CommentCreateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, CommentGates::CREATE);

        return HttpResponseHelper::success(message: 'Comment created successfully', data: $this->commentRepository->create($dto), status: Response::HTTP_CREATED);
    }

    public function update(CommentUpdateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, CommentGates::UPDATE, $dto->_authorId);
        $this->commentRepository->update($dto);

        return HttpResponseHelper::success(message: 'Comment updated successfully');
    }

    public function delete(CommentDeleteRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, CommentGates::DELETE, $dto->_authorId);

        $this->commentRepository->delete($dto);

        return HttpResponseHelper::success(message: 'Comment deleted successfully');
    }
}
