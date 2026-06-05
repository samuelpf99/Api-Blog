<?php

namespace App\Modules\Media\Repositories;

use App\Modules\Media\Dtos\MediaCreateDto;
use App\Modules\Media\Dtos\MediaDeleteDto;
use App\Modules\Media\Dtos\MediaGetAllDto;
use App\Modules\Media\Dtos\MediaGetDto;
use App\Modules\Media\Dtos\MediaUpdateDto;
use App\Modules\Media\Exceptions\MediaRepositoryException;
use App\Modules\Media\Models\Media;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Base\BaseRepository;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Contracts\RepositoryInterface;
use Closure;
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

            $media = Media::create([
                'filename' => $dto->filename,
                'filename_stored' => $dto->filenameStored,
                'url' => $dto->url,
                'mimetype' => $dto->mimetype,
                'extension' => $dto->extension,
                'size' => $dto->size,
                'dimension' => $dto->dimension,
                'owner_id' => $dto->ownerId,
            ]);

            return $media;
        });
    }

    public function delete(BaseDto|MediaDeleteDto $dto): Media
    {
        return $this->catchException(
            function () use ($dto) {
                $media = Media::findOrFail($dto->id);
                $media->delete();

                return $media;
            }
        );
    }

    public function update(BaseDto|MediaUpdateDto $dto): bool
    {

        return $this->catchException(function () use ($dto) {
            $media = Media::findOrFail($dto->id);
            $updated = $media->update(
                ['filename' => $dto->filename.'.'.$media->extension]
            );

            return $updated;
        });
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
