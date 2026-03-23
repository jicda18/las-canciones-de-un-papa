<?php

namespace App\Actions;

use App\Models\Link;
use Illuminate\Database\Eloquent\Model;

class CreateLink
{
    public function execute(Model $linkable, int $storeId, string $url, int $position): Link
    {
        return Link::create([
            'store_id' => $storeId,
            'linkable_id' => $linkable->getKey(),
            'linkable_type' => $linkable->getMorphClass(),
            'url' => $url,
            'position' => $position,
        ]);
    }
}
