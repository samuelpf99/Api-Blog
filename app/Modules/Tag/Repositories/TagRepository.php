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
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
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

            return Tag::create([
                'name' => $dto->name,
            ]);
        });
    }

    public function delete(BaseDto|TagDeleteDto $dto): bool
    {
        return $this->catchException(function () use ($dto) {
            $tag = Tag::findOrFail($dto->id);
            return $tag->delete();
        });
    }

    public function update(BaseDto|TagUpdateDto $dto): Model
    {

        return $this->catchException(function () use ($dto) {
            $tag = Tag::findOrFail($dto->id);
            return $tag->update(
                $dto->toArray(),
            );
        });
    }

    public function catchException(Closure $operation)
    {
        try {
            return $operation();
        } catch (Throwable $e) {
            throw new TagRepositoryException('Error in ' . $this::class, previous: $e);
        }
    }
}
