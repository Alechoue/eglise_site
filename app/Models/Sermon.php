<?php

namespace App\Models;

use Database\Factories\SermonFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sermon extends Model
{
    public const PLACEHOLDER_VIDEO_ID = 'VIDEO_ID';

    /** @use HasFactory<SermonFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'preached_at',
        'video_id',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'preached_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function embedUrl(): ?string
    {
        if (
            ! is_string($this->video_id)
            || $this->video_id === self::PLACEHOLDER_VIDEO_ID
            || preg_match('/\A[A-Za-z0-9_-]{11}\z/', $this->video_id) !== 1
        ) {
            return null;
        }

        return 'https://www.youtube.com/embed/'.$this->video_id;
    }
}
