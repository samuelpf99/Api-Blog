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
    public function saveToDisk(UploadedFile $file, string|null $name = null, string $folder = 'uploads', string $disk = 'public'): true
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
    // public function genDownloadUrl(string $fileName)
    // {
    //     return $this->catchException(function () use ($fileName) {
    //         $responseForDownload = $this->storage::disk('public')->path('files/' . $fileName);

    //         if ($responseForDownload) {
    //             return $responseForDownload;
    //         }
    //         throw new Exception('An unexpected error ocurred downloading file');
    //     });
    // }
    // public function rename(string $name, string $newName)
    // {
    //     return $this->catchException(function () use ($name, $newName) {
    //         $extension = $this->extractExtension($name);
    //         $prefix = uniqid() . '_';
    //         $newFileName =  $prefix . $newName . $extension;
    //         $filePath = 'files/' . $newFileName;
    //         $renamed = $this->storage::disk('public')->move("files/$name", $filePath);
    //         if ($renamed) {
    //             return ['url' => $this->storage::url($filePath), 'name' => $newFileName];
    //         }
    //         throw new Exception('An unexpected error ocurred renaming file');
    //     });
    // }
    // protected function extractExtension(string $fileName)
    // {
    //     $checKExtension = preg_match('/(\..*)$/', $fileName, $matches);
    //     if ($matches) {
    //         return $matches[1];
    //     }
    //     throw new Exception("An unexpected error ocurred , the file does not have a extension or is invalid");
    // }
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
