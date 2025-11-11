<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FileUpload extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'original_name',
        'status',
        'error_message',
        'processed_rows',
        'total_rows',
    ];

    protected $casts = [
        'processed_rows' => 'integer',
        'total_rows' => 'integer',
    ];

    // Accessors
    public function getUploadTimeAttribute(): string
    {
        return $this->created_at->format('n-j-y g:ia');
    }

    public function getTimeAgoAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    public function getProgressPercentageAttribute(): int
    {
        if ($this->total_rows == 0) {
            return 0;
        }

        return (int) round(($this->processed_rows / $this->total_rows) * 100);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'yellow',
            'processing' => 'blue',
            'completed' => 'green',
            'failed' => 'red',
            default => 'gray'
        };
    }
}
