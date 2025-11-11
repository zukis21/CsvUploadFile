<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FileUploadResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'filename' => $this->filename,
            'original_name' => $this->original_name,
            'status' => $this->status,
            'status_color' => $this->status_color,
            'error_message' => $this->error_message,
            'processed_rows' => $this->processed_rows,
            'total_rows' => $this->total_rows,
            'progress_percentage' => $this->progress_percentage,
            'upload_time' => $this->upload_time,
            'time_ago' => $this->time_ago,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
