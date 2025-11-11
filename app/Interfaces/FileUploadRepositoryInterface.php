<?php

namespace App\Interfaces;

use App\Models\FileUpload;
use Illuminate\Database\Eloquent\Collection;

interface FileUploadRepositoryInterface
{
    public function getAll(): Collection;
    public function findById(int $id): ?FileUpload;
    public function create(array $data): FileUpload;
    public function update(FileUpload $fileUpload, array $data): bool;
    public function getLatest(int $limit = 10): Collection;
    public function updateStatus(FileUpload $fileUpload, string $status, ?string $errorMessage = null): bool;
}
