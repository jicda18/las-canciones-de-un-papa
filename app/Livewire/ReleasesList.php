<?php

namespace App\Livewire;

use App\Models\Release;
use Livewire\Component;
use Livewire\WithPagination;

class ReleasesList extends Component
{
    use WithPagination;

    public int $perPage = 12;

    public function render()
    {
        $releases = Release::query()
            ->released()
            ->latest('release_date')
            ->paginate($this->perPage);

        return view('livewire.releases-list', [
            'releases' => $releases,
        ]);
    }
}
