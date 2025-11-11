<?php

namespace App\Jobs;

use App\Models\FileUpload;
use App\Services\ProductProcessorService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessCsvUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $fileUpload;
    public $tries = 3;
    public $timeout = 300;
    public $backoff = [10, 30, 60];

    public function __construct(FileUpload $fileUpload)
    {
        $this->fileUpload = $fileUpload;
    }

    public function handle(ProductProcessorService $csvProcessorService): void
    {
        try {
            $csvProcessorService->processFile($this->fileUpload);
        } catch (\Exception $e) {
            Log::error('CSV processing failed: ' . $e->getMessage(), [
                'file_upload_id' => $this->fileUpload->id,
                'exception' => $e
            ]);

            $this->fail($e);
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('CSV processing job failed: ' . $exception->getMessage(), [
            'file_upload_id' => $this->fileUpload->id,
        ]);
    }
}
