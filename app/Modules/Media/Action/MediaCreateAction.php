<?php

namespace App\Modules\Media\Action;

use App\Modules\Media\Dtos\MediaCreateDto;
use App\Modules\Media\Repositories\MediaRepository;
use App\Modules\Shared\Services\FileSystemService;

final class MediaCreateAction
{

    public function __construct(protected FileSystemService $fileSystemService, protected  MediaRepository $mediaRepository) {}

    public function execute(MediaCreateDto $dto)
    {
        $this->fileSystemService->saveToDisk(file: $dto->file, name: $dto->filenameStored);
        return $this->mediaRepository->create($dto);
    }
}
