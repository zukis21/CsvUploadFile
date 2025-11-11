<?php

namespace App\Services;

use App\Interfaces\FileUploadRepositoryInterface;
use App\Jobs\ProcessCsvUploadJob;
use App\Models\FileUpload;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    public function __construct(
        private FileUploadRepositoryInterface $fileUploadRepository
    ) {}

    public function uploadFile(UploadedFile $file): FileUpload
    {
        // Generate unique filename
        $originalName = $file->getClientOriginalName();
        $filename = Str::random(40) . '_' . time() . '.csv';

        // Store file
        $file->storeAs('uploads', $filename);

        // Create file upload record
        $fileUpload = $this->fileUploadRepository->create([
            'filename' => $filename,
            'original_name' => $originalName,
            'status' => 'pending',
        ]);

        // Dispatch job to process CSV (Redis Queue)
        ProcessCsvUploadJob::dispatch($fileUpload);

        return $fileUpload;
    }

    public function getUploadHistory(): Collection
    {
        return $this->fileUploadRepository->getLatest(20);
    }

    public function getUploadById(int $id): ?FileUpload
    {
        return $this->fileUploadRepository->findById($id);
    }
}
