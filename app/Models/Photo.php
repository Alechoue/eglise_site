<?php

namespace App\Models;

use Database\Factories\PhotoFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Photo extends Model
{
    /** @use HasFactory<PhotoFactory> */
    use HasFactory;

    protected $fillable = [
        'album_id',
        'path',
        'caption',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
        ];
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    public function thumbnailPath(): string
    {
        if (strtolower(pathinfo($this->path, PATHINFO_EXTENSION)) !== 'webp') {
            return $this->path;
        }

        return substr($this->path, 0, -5).'-thumb.webp';
    }

    protected static function booted(): void
    {
        static::deleted(function (Photo $photo): void {
            $paths = array_filter([$photo->path, $photo->thumbnailPath()]);
            Storage::disk('uploads')->delete($paths);
        });
    }
}
