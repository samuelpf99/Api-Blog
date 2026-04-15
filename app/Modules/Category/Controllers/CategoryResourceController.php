<?php

namespace App\Modules\Category\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Category\Repositories\CategoryRepository;
use App\Modules\Category\Requests\CategoryCreateRequest;
use App\Modules\Category\Requests\CategoryDeleteRequest;
use App\Modules\Category\Requests\CategoryGetAllRequest;
use App\Modules\Category\Requests\CategoryGetRequest;
use App\Modules\Category\Requests\CategoryUpdateRequest;
use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Helpers\HttpResponseHelper;
use Illuminate\Support\Facades\Log;

class CategoryResourceController extends Controller
{

    public function __construct(protected CategoryRepository $categoryRepository) {}

    public function get(CategoryGetRequest $request)
    {


        $dto = $request->toDto();
        return HttpResponseHelper::success(message: 'Category found successfully', data: $this->categoryRepository->get($dto));
    }

    public function getAll(CategoryGetAllRequest $request)
    {


        $dto = $request->toDto();
        return HttpResponseHelper::success(message: 'Categories retrieved successfully', data: $this->categoryRepository->getAll($dto));
    }

    public function create(CategoryCreateRequest $request)
    {

        $dto = $request->toDto();
        $this->categoryRepository->create($dto);
        return HttpResponseHelper::success(message: 'Category created successfully');
    }

    public function delete(CategoryDeleteRequest $request)
    {

        $dto = $request->toDto();
        $this->categoryRepository->delete($dto);
        return HttpResponseHelper::success(message: 'Category deleted successfully');
    }

    public function update(CategoryUpdateRequest $request)
    {

        $dto = $request->toDto();
        return HttpResponseHelper::success(message: 'Category updated successfully', data: $this->categoryRepository->update($dto));
    }
}
