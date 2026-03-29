<?php

namespace App\Livewire;

use App\Models\Track;
use Livewire\Component;
use Livewire\WithPagination;

class TracksList extends Component
{
    use WithPagination;

    public int $perPage = 12;

    public function render()
    {
        $tracks = Track::query()
            ->join('releases', 'tracks.release_id', '=', 'releases.id')
            ->select('tracks.*')
            ->whereHas('release', function ($query) {
                $query->released();
            })
            ->orderByDesc('releases.release_date')
            ->with('release')
            ->paginate($this->perPage);

        return view('livewire.tracks-list', [
            'tracks' => $tracks,
        ]);
    }
}
