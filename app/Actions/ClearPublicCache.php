<?php

namespace App\Actions;

use Illuminate\Support\Facades\Cache;

class ClearPublicCache
{
    /**
     * Flush cache tags if supported, otherwise flush whole cache.
     *
     * @param array|string|null $tags
     * @return void
     */
    public static function flush(array|string|null $tags = null): void
    {
        try {
            if (is_null($tags)) {
                $tags = ['public'];
            }

            // Normalize to array
            $tags = is_array($tags) ? $tags : [$tags];

            if (Cache::getStore() instanceof \Illuminate\Cache\TaggableStore) {
                Cache::tags($tags)->flush();
                return;
            }

            // Fallback: flush entire cache
            Cache::flush();
        } catch (\Throwable $e) {
            // swallow errors to avoid breaking flow
        }
    }
}
