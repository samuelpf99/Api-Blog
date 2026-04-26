<?php

namespace App\Modules\Category\Repositories;

use App\Models\Category;
use App\Modules\Category\Dtos\CategoryCreateDto;
use App\Modules\Category\Dtos\CategoryDeleteDto;
use App\Modules\Category\Dtos\CategoryGetAllDto;
use App\Modules\Category\Dtos\CategoryGetDto;
use App\Modules\Category\Dtos\CategoryUpdateDto;
use App\Modules\Category\Exceptions\CategoryRepositoryException;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Base\BaseRepository;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Contracts\RepositoryInterface;
use Closure;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Throwable;

class CategoryRepository extends BaseRepository implements CatchExceptionInterface, RepositoryInterface
{
    public function __construct(Category $model)
    {
        parent::__construct($model);
    }

    public function get(BaseDto|CategoryGetDto $dto): ?Model
    {
        return $this->catchException(function () use ($dto) {
            $category = Category::with($dto->with)->withCount($dto->counts)->find($dto->id);
            if (! $category) {
                throw new CategoryRepositoryException('Category not found');
            }
            return $category;
        });
    }

    public function getAll(BaseDto|CategoryGetAllDto $dto): Collection
    {
        return $this->catchException(function () use ($dto) {
            $query = Category::query();
            $this->model->filter($query, $dto->filters);
            return $query->with($dto->with)->withCount($dto->counts)->orderBy($dto->orderby, $dto->direction)->offset($dto->offset)->limit($dto->limit)->get();
        });
    }

    public function create(BaseDto|CategoryCreateDto $dto): Category
    {

        return $this->catchException(function () use ($dto) {
            $category = Category::create([
                'name'      => $dto->name,
            ]);
            if (!$category) {
                throw new Exception('Error creating category');
            }
            return  $category;
        });
    }

    public function delete(BaseDto|CategoryDeleteDto $dto): bool
    {
        return $this->catchException(function () use ($dto) {
            $category = Category::find($dto->id);
            if ($category) {
                $category->delete();

                return true;
            } else {
                throw new CategoryRepositoryException('Category not found');
            }
        });
    }

    public function update(BaseDto|CategoryUpdateDto $dto): Model
    {

        return $this->catchException(function () use ($dto) {
            $category = Category::find($dto->id);
            if ($category) {
                $category->update(
                    $dto->toArray(),
                );

                return $category;
            } else {
                throw new ModelNotFoundException('Category not found');
            }
        });
    }

    public function catchException(Closure $operation)
    {
        try {
            return $operation();
        } catch (QueryException $e) {
            throw new CategoryRepositoryException('Error in category repository', previous: $e);
        } catch (Throwable $e) {
            throw new CategoryRepositoryException('Error in category repository', previous: $e);
        }
    }
}
