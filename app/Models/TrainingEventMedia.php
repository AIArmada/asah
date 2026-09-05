<?php

namespace App\Models;

use Database\Factories\TrainingEventMediaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'training_event_id',
    'media_type',
    'storage_disk',
    'storage_path',
    'external_url',
    'source_url',
    'original_name',
    'caption',
    'alt_text',
    'mime_type',
    'sort_order',
    'is_featured',
    'is_published',
])]
class TrainingEventMedia extends Model
{
    /** @use HasFactory<TrainingEventMediaFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function trainingEvent(): BelongsTo
    {
        return $this->belongsTo(TrainingEvent::class);
    }
}
