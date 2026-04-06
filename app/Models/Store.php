<?php

namespace App\Models;

use Database\Factories\StoreFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

#[Fillable(['name', 'logo_path', 'position', 'artist_url'])]
class Store extends Model
{
    /** @use HasFactory<StoreFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'position' => 'integer',
        ];
    }

    protected function logo(): Attribute
    {
        return Attribute::make(
            get: fn () => filter_var($this->logo_path, FILTER_VALIDATE_URL)
                ? $this->logo_path
                : Storage::url($this->logo_path),
        );
    }

    public function links(): HasMany
    {
        return $this->hasMany(Link::class);
    }

    protected static function booted(): void
    {
        static::saved(function () {
            \App\Actions\ClearPublicCache::flush(['public', 'stores']);
        });

        static::deleted(function () {
            \App\Actions\ClearPublicCache::flush(['public', 'stores']);
        });
    }
}
