<?php

namespace App\Services;

use App\Models\File\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileService
{
    public function uploadFile(UploadedFile $file, $model, string $type = 'document', bool $status = true): File
    {
        $path = $file->store('uploads', 'public');

        return $model->file()->updateOrCreate(
            [],
            [
                'path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getClientMimeType(),
                'type' => $type,
                'status' => $status,
            ]
        );
    }

    public function deleteFile(File $file): ?bool
    {
        if (Storage::disk('public')->exists($file->path)) {
            Storage::disk('public')->delete($file->path);
        }

        return $file->delete();
    }
}
