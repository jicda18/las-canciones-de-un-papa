<?php

namespace App\Models;

use Database\Factories\ReleaseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

#[Fillable(['title', 'slug', 'cover_path', 'release_date', 'smart_link_url', 'description'])]
class Release extends Model
{
    /** @use HasFactory<ReleaseFactory> */
    use HasFactory;

    /**
     * The relations to eager load on every query.
     *
     * @var array
     */
    // protected $with = ['tracks'];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
        ];
    }

    protected function cover(): Attribute
    {
        return Attribute::make(
            get: fn () => filter_var($this->cover_path, FILTER_VALIDATE_URL)
                ? $this->cover_path
                : Storage::url($this->cover_path),
        );
    }

    protected function type(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->tracks()->count() > 1 ? 'album' : 'single',
        );
    }

    /**
     * Scope a query to only include releases of a given type.
     */
    #[Scope]
    protected function ofType(Builder $query, string $type): void
    {
        if ($type === 'album') {
            $query->has('tracks', '>', 1);
        } else {
            $query->has('tracks', '<=', 1);
        }
    }

    #[Scope]
    protected function released(Builder $query): void
    {
        $query->where('release_date', '<=', now());
    }

    #[Scope]
    protected function upcoming(Builder $query): void
    {
        $query->where('release_date', '>', now());
    }

    public function tracks(): HasMany
    {
        return $this->hasMany(Track::class);
    }

    public function links(): MorphMany
    {
        return $this->morphMany(Link::class, 'linkable');
    }

    protected static function booted(): void
    {
        static::saved(function () {
            \App\Actions\ClearPublicCache::flush(['public', 'releases']);
        });

        static::deleted(function () {
            \App\Actions\ClearPublicCache::flush(['public', 'releases']);
        });
    }
}
