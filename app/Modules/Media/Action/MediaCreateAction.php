<?php

namespace App\Modules\Media\Action;

use Illuminate\Contracts\Filesystem\Filesystem;

final class MediaCreateAction
{

    public function __construct(protected Filesystem $fileSystem) {}

    public function execute() {
        
    }
}
