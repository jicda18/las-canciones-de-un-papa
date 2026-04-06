<?php

namespace App\Models;

use Database\Factories\TrackFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

#[Fillable(['release_id', 'title', 'slug', 'cover_path', 'duration', 'description', 'position'])]
class Track extends Model
{
    /** @use HasFactory<TrackFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'duration' => 'integer',
            'release_id' => 'integer',
            'position' => 'integer',
        ];
    }

    protected function cover(): Attribute
    {
        return Attribute::make(
            get: fn () => filter_var($this->cover_path, FILTER_VALIDATE_URL) ? $this->cover_path : Storage::url($this->cover_path),
        );
    }

    protected function durationFormatted(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->duration ? gmdate('i:s', $this->duration) : null,
        );
    }

    public function release(): BelongsTo
    {
        return $this->belongsTo(Release::class);
    }

    public function links(): MorphMany
    {
        return $this->morphMany(Link::class, 'linkable');
    }

    protected static function booted(): void
    {
        static::saved(function () {
            \App\Actions\ClearPublicCache::flush(['public', 'tracks']);
        });

        static::deleted(function () {
            \App\Actions\ClearPublicCache::flush(['public', 'tracks']);
        });
    }
}
