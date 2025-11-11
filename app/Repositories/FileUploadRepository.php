<?php

namespace App\Repositories;

use App\Interfaces\FileUploadRepositoryInterface;
use App\Models\FileUpload;
use Illuminate\Database\Eloquent\Collection;

class FileUploadRepository implements FileUploadRepositoryInterface
{
    public function getAll(): Collection
    {
        return FileUpload::orderBy('created_at', 'desc')->get();
    }

    public function findById(int $id): ?FileUpload
    {
        return FileUpload::find($id);
    }

    public function create(array $data): FileUpload
    {
        return FileUpload::create($data);
    }

    public function update(FileUpload $fileUpload, array $data): bool
    {
        return $fileUpload->update($data);
    }

    public function getLatest(int $limit = 10): Collection
    {
        return FileUpload::orderBy('created_at', 'desc')->limit($limit)->get();
    }

    public function updateStatus(FileUpload $fileUpload, string $status, ?string $errorMessage = null): bool
    {
        $data = ['status' => $status];

        if ($errorMessage) {
            $data['error_message'] = $errorMessage;
        }

        return $fileUpload->update($data);
    }
}
