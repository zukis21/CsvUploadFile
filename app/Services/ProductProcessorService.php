<?php

namespace App\Services;

use App\Interfaces\FileUploadRepositoryInterface;
use App\Interfaces\ProductRepositoryInterface;
use App\Models\FileUpload;
use Illuminate\Support\Facades\Storage;
use League\Csv\Reader;
use League\Csv\Statement;

class ProductProcessorService
{
    public function __construct(
        private ProductRepositoryInterface $productRepository,
        private FileUploadRepositoryInterface $fileUploadRepository
    ) {}

    public function processFile(FileUpload $fileUpload): void
    {
        try {
            $this->fileUploadRepository->updateStatus($fileUpload, 'processing');

            $filePath = Storage::path('uploads/' . $fileUpload->filename);

            if (!file_exists($filePath)) {
                throw new \Exception("File not found: {$fileUpload->filename}");
            }

            // Read and clean CSV content
            $content = file_get_contents($filePath);
            $utf8Content = mb_convert_encoding($content, 'UTF-8', 'UTF-8');
            $cleanedContent = preg_replace('/[^\x{0009}\x{000A}\x{000D}\x{0020}-\x{D7FF}\x{E000}-\x{FFFD}]+/u', ' ', $utf8Content);

            $csv = Reader::createFromString($cleanedContent);
            $csv->setHeaderOffset(0);

            $records = Statement::create()->process($csv);
            $totalRows = count($records);

            $this->fileUploadRepository->update($fileUpload, ['total_rows' => $totalRows]);

            $processedRows = 0;
            $successfulRows = 0;

            foreach ($records as $record) {
                try {
                    $this->processRow($record);
                    $successfulRows++;
                } catch (\Exception $e) {
                    // Log error but continue processing other rows
                    \Log::error("Error processing row: " . $e->getMessage(), [
                        'record' => $record,
                        'file_upload_id' => $fileUpload->id
                    ]);
                }

                $processedRows++;

                // Update progress every 10 rows
                if ($processedRows % 10 == 0) {
                    $this->fileUploadRepository->update($fileUpload, ['processed_rows' => $processedRows]);
                }
            }

            // Final update
            $this->fileUploadRepository->updateStatus($fileUpload, 'completed');
        } catch (\Exception $e) {
            $this->fileUploadRepository->updateStatus($fileUpload, 'failed', $e->getMessage());
            throw $e;
        }
    }

    private function processRow(array $record): void
    {
        $cleanedRecord = $this->cleanRecord($record);

        // Validate required field
        if (empty($cleanedRecord['UNIQUE_KEY'])) {
            throw new \Exception('UNIQUE_KEY is required');
        }

        $this->productRepository->upsert([
            'unique_key' => $cleanedRecord['UNIQUE_KEY'],
            'product_title' => $cleanedRecord['PRODUCT_TITLE'] ?? '',
            'product_description' => $cleanedRecord['PRODUCT_DESCRIPTION'] ?? '',
            'style' => $cleanedRecord['STYLE#'] ?? '',
            'sanmar_mainframe_color' => $cleanedRecord['SANMAR_MAINFRAME_COLOR'] ?? '',
            'size' => $cleanedRecord['SIZE'] ?? '',
            'color_name' => $cleanedRecord['COLOR_NAME'] ?? '',
            'piece_price' => floatval($cleanedRecord['PIECE_PRICE'] ?? 0),
        ]);
    }

    private function cleanRecord(array $record): array
    {
        $cleaned = [];

        foreach ($record as $key => $value) {
            $cleanedValue = trim(preg_replace('/[^\x{0009}\x{000A}\x{000D}\x{0020}-\x{D7FF}\x{E000}-\x{FFFD}]+/u', ' ', $value ?? ''));
            $cleaned[$key] = $cleanedValue === '' ? null : $cleanedValue;
        }

        return $cleaned;
    }
}
