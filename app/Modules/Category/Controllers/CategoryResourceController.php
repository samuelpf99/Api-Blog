<?php

namespace App\Modules\Category\Controllers;

use App\Modules\Category\Gates\CategoryGates;
use App\Modules\Category\Repositories\CategoryRepository;
use App\Modules\Category\Requests\CategoryCreateRequest;
use App\Modules\Category\Requests\CategoryDeleteRequest;
use App\Modules\Category\Requests\CategoryGetAllRequest;
use App\Modules\Category\Requests\CategoryGetRequest;
use App\Modules\Category\Requests\CategoryUpdateRequest;
use App\Modules\Shared\Base\BaseController;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Http\Response;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth:sanctum', except: ['get', 'getAll'])]
class CategoryResourceController extends BaseController
{
    public function __construct(protected CategoryRepository $categoryRepository) {}

    public function get(CategoryGetRequest $request)
    {
        $dto = $request->toDto();

        // $this->checkIfUserCan($request, CategoryGates::GET);
        return HttpResponseHelper::success(message: 'Category found successfully', data: $this->categoryRepository->get($dto));
    }

    public function getAll(CategoryGetAllRequest $request)
    {
        $dto = $request->toDto();

        // $this->checkIfUserCan($request, CategoryGates::GET_ALL);
        return HttpResponseHelper::success(message: 'Categories retrieved successfully', data: $this->categoryRepository->getAll($dto));
    }

    public function create(CategoryCreateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, CategoryGates::CREATE);

        return HttpResponseHelper::success(message: 'Category created successfully', data: $this->categoryRepository->create($dto), status: Response::HTTP_CREATED);
    }

    public function update(CategoryUpdateRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, CategoryGates::UPDATE);
        $this->categoryRepository->update($dto);

        return HttpResponseHelper::success(message: 'Category updated successfully');
    }

    public function delete(CategoryDeleteRequest $request)
    {
        $dto = $request->toDto();
        $this->checkIfUserCan($request, CategoryGates::DELETE);
        $this->categoryRepository->delete($dto);

        return HttpResponseHelper::success(message: 'Category deleted successfully');
    }
}
