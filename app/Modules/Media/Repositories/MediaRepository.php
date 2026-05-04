<?php

namespace App\Modules\Media\Repositories;

use App\Models\Media;
use App\Modules\Media\Dtos\MediaCreateDto;
use App\Modules\Media\Dtos\MediaDeleteDto;
use App\Modules\Media\Dtos\MediaGetAllDto;
use App\Modules\Media\Dtos\MediaGetDto;
use App\Modules\Media\Dtos\MediaUpdateDto;
use App\Modules\Media\Exceptions\MediaRepositoryException;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Base\BaseRepository;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Contracts\RepositoryInterface;
use Closure;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Throwable;

final class MediaRepository extends BaseRepository implements CatchExceptionInterface, RepositoryInterface
{
    public function __construct(Media $model)
    {
        parent::__construct($model);
    }

    public function get(BaseDto|MediaGetDto $dto): Media
    {
        return $this->catchException(function () use ($dto) {
            $media = Media::with($dto->with)->withCount($dto->counts)->findOrFail($dto->id);

            return $media;
        });
    }

    public function getAll(BaseDto|MediaGetAllDto $dto): Collection
    {
        return $this->catchException(function () use ($dto) {
            $query = Media::query();
            $this->model->filter($query, $dto->filters);

            return $query->with($dto->with)->withCount($dto->counts)->orderBy($dto->orderby, $dto->direction)->offset($dto->offset)->limit($dto->limit)->get();
        });
    }

    public function create(BaseDto|MediaCreateDto $dto): Media
    {

        return $this->catchException(function () use ($dto) {
            return DB::transaction(function () use ($dto) {
                $media = Media::create([
                    'title' => $dto->title,
                    'content' => $dto->content,
                    'state' => $dto->state,
                    'author_id' => $dto->authorId,
                    'category_id' => $dto->categoryId,
                ]);

                $this->addTags($media, $dto->tags);

                return $media;
            });
        });
    }

    public function delete(BaseDto|MediaDeleteDto $dto): bool
    {
        return $this->catchException(
            function () use ($dto) {
                $media = Media::findOrFail($dto->id);

                return $media->delete();
            }
        );
    }

    public function update(BaseDto|MediaUpdateDto $dto): bool
    {

        return $this->catchException(function () use ($dto) {
            return DB::transaction(function () use ($dto) {
                $media = Media::findOrFail($dto->id);
                $updated = $media->update(
                    $dto->toArray(),
                );
                $this->updateTags($media, $dto->tags);

                return $updated;
            });
        });
    }

    protected function addTags(Media $media, array $tags)
    {
        if (is_null($tags)) {
            return;
        }
        $media->tags()->attachOrFail($tags);
    }

    protected function deleteTags(Media $media, array $tags)
    {
        if (is_null($tags)) {
            return;
        }

        return $media->tags()->detachOrFail($tags);
    }

    protected function updateTags(Media $media, array $tags)
    {
        if (is_null($tags)) {
            return;
        }

        return $media->tags()->syncOrFail($tags);
    }

    public function catchException(Closure $operation)
    {
        try {
            return $operation();
        } catch (Throwable $e) {
            throw new MediaRepositoryException('Error in '.$this::class, previous: $e);
        }
    }
}
