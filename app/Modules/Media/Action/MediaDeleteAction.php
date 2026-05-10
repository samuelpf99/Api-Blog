<?php

namespace App\Modules\Media\Action;

use App\Modules\Media\Dtos\MediaCreateDto;
use App\Modules\Media\Dtos\MediaDeleteDto;
use App\Modules\Media\Repositories\MediaRepository;
use App\Modules\Shared\Services\FileSystemService;

final class MediaDeleteAction
{

    public function __construct(protected FileSystemService $fileSystemService, protected  MediaRepository $mediaRepository) {}

    public function execute(MediaDeleteDto $dto)
    {
        $mediaDeleted = $this->mediaRepository->delete($dto);
        if ($mediaDeleted) {
            return $this->fileSystemService->destroy(filename: $mediaDeleted->filename_stored);
        }
    }
}
