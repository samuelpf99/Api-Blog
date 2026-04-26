<?php

namespace App\Modules\Tag\Repositories;

use App\Models\Tag;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Base\BaseRepository;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Contracts\RepositoryInterface;
use App\Modules\Tag\Dtos\TagCreateDto;
use App\Modules\Tag\Dtos\TagDeleteDto;
use App\Modules\Tag\Dtos\TagGetAllDto;
use App\Modules\Tag\Dtos\TagGetDto;
use App\Modules\Tag\Dtos\TagUpdateDto;
use App\Modules\Tag\Exceptions\TagRepositoryException;
use Closure;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Throwable;

class TagRepository extends BaseRepository implements CatchExceptionInterface, RepositoryInterface
{
    public function __construct(Tag $model)
    {
        parent::__construct($model);
    }

    public function get(BaseDto|TagGetDto $dto): ?Model
    {
        return $this->catchException(function () use ($dto) {
            $tag = Tag::with($dto->with)->withCount($dto->counts)->find($dto->id);
            if (! $tag) {
                throw new TagRepositoryException('Tag not found');
            }

            return $tag;
        });
    }

    public function getAll(BaseDto|TagGetAllDto $dto): Collection
    {
        return $this->catchException(function () use ($dto) {
            $query = Tag::query();
            $this->model->filter($query, $dto->filters);

            return $query->with($dto->with)->withCount($dto->counts)->orderBy($dto->orderby, $dto->direction)->offset($dto->offset)->limit($dto->limit)->get();
        });
    }

    public function create(BaseDto|TagCreateDto $dto): Tag
    {

        return $this->catchException(function () use ($dto) {
            $tag = Tag::create([
                'name'      => $dto->name,
            ]);
            if (! $tag) {
                throw new Exception('Error creating tag');
            }
            return $tag;
        });
    }

    public function delete(BaseDto|TagDeleteDto $dto): bool
    {
        return $this->catchException(function () use ($dto) {
            $tag = Tag::find($dto->id);
            if ($tag) {
                $tag->delete();

                return true;
            } else {
                throw new TagRepositoryException('Tag not found');
            }
        });
    }

    public function update(BaseDto|TagUpdateDto $dto): Model
    {

        return $this->catchException(function () use ($dto) {
            $tag = Tag::find($dto->id);
            if ($tag) {
                $tag->update(
                    $dto->toArray(),
                );

                return $tag;
            } else {
                throw new ModelNotFoundException('Tag not found');
            }
        });
    }

    public function catchException(Closure $operation)
    {
        try {
            return $operation();
        } catch (QueryException $e) {
            throw new TagRepositoryException('Error in tag repository', previous: $e);
        } catch (Throwable $e) {
            throw new TagRepositoryException('Error in tag repository', previous: $e);
        }
    }
}
