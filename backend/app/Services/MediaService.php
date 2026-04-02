<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaService
{
    public function uploadImage(UploadedFile $file, string $directory): string
    {
        $path = $file->store($directory, 'public');
        return $path;
    }

    public function deleteImage(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }
        return false;
    }

    public function getImageUrl(string $path): string
    {
        return Storage::url($path);
    }
}
