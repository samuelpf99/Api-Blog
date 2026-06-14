<?php

namespace App\Modules\Shared\Services;

use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Exceptions\FileSystemServiceException;
use Closure;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileSystemService implements CatchExceptionInterface
{
    protected Storage $storage;
    // protected UploadedFile $file;
    // protected string $name;
    // protected string $extension;
    // protected string $dimension;
    // protected string $folder;
    // protected string $disk;

    public function __construct()
    {

        $this->storage = new Storage;
    }

    public function saveToDisk(UploadedFile $file, ?string $name = null, string $folder = 'uploads', string $disk = 'public'): true
    {

        return $this->catchException(function () use ($file, $name, $folder, $disk) {

            $stored = $file->storeAs($folder, $name, $disk);

            if ($stored) {
                return true;
            }
            throw new FileSystemServiceException('The file could not be stored, check you have the permissions to read and write');
        });
    }

    public function destroy(string $filename, string $folder = 'uploads', string $disk = 'public'): true
    {
        return $this->catchException(function () use ($disk, $filename, $folder) {
            $deleted = $this->storage::disk($disk)->delete("$folder/" . $filename);
            if ($deleted) {
                return true;
            }
            throw new FileSystemServiceException('The file could not be deleted, check you have the permissions to read and write');
        });
    }

    public function catchException(Closure $operation)
    {
        try {
            return $operation();
        } catch (Exception $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw new Exception($e . FileSystemService::class);
        }
    }
}
