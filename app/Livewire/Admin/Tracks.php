<?php

namespace App\Livewire\Admin;

use App\Models\Release;
use App\Models\Track;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;
use App\Services\ImageService;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app', ['title' => 'Canciones'])]
#[Title('Canciones')]
class Tracks extends Component
{
    use WithFileUploads;
    use WithPagination;

    public ?int $editingTrackId = null;

    public ?int $deletingTrackId = null;

    public string $search = '';

    public ?int $release_id = null;

    public string $title = '';

    public string $slug = '';

    public $coverFile = null;

    public string $existingCoverPath = '';

    public ?int $duration = null;

    public string $description = '';

    public ?int $position = null;

    public function openCreate(): void
    {
        $this->resetForm();
        Flux::modal('track-modal')->show();
    }

    public function openEdit(Track $track): void
    {
        $this->resetForm();
        $this->editingTrackId = $track->id;
        $this->release_id = $track->release_id;
        $this->title = $track->title;
        $this->slug = $track->slug;
        $this->duration = $track->duration;
        $this->description = $track->description ?? '';
        $this->position = $track->position;
        $this->existingCoverPath = $track->cover_path ?? '';

        Flux::modal('track-modal')->show();
    }

    public function save(): void
    {
        $this->validate([
            'release_id' => 'required|exists:releases,id',
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable', 'string', 'max:255',
                Rule::unique('tracks', 'slug')->ignore($this->editingTrackId),
            ],
            'coverFile' => 'nullable|image|max:10240',
            'duration' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'position' => 'nullable|integer',
        ]);

        $coverPath = $this->existingCoverPath;

        if ($this->coverFile) {
            if ($this->editingTrackId && $this->existingCoverPath && ! filter_var($this->existingCoverPath, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($this->existingCoverPath);
            }

            $newPath = ImageService::processAndStoreUpload($this->coverFile, 'tracks');
            if ($newPath) {
                $coverPath = $newPath;
            }
        }

        $slug = $this->slug ?: Str::slug($this->title);
        $position = $this->position;

        if (! $this->editingTrackId && is_null($position)) {
            $maxPosition = Track::where('release_id', $this->release_id)->max('position') ?? 0;
            $position = $maxPosition + 1;
        }

        if ($this->editingTrackId) {
            $track = Track::findOrFail($this->editingTrackId);
            $track->update([
                'release_id' => $this->release_id,
                'title' => $this->title,
                'slug' => $slug,
                'cover_path' => $coverPath,
                'duration' => $this->duration,
                'description' => $this->description,
                'position' => $position,
            ]);
        } else {
            Track::create([
                'release_id' => $this->release_id,
                'title' => $this->title,
                'slug' => $slug,
                'cover_path' => $coverPath ?: '',
                'duration' => $this->duration,
                'description' => $this->description,
                'position' => $position,
            ]);
        }

        $this->closeModal();
        $this->dispatch('track-saved');
    }

    public function confirmDelete(int $trackId): void
    {
        $this->deletingTrackId = $trackId;
        Flux::modal('delete-confirm-modal')->show();
    }

    public function delete(): void
    {
        $track = Track::findOrFail($this->deletingTrackId);

        if ($track->cover_path && ! filter_var($track->cover_path, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($track->cover_path);
        }

        $track->delete();

        $this->cancelDelete();
    }

    public function cancelDelete(): void
    {
        $this->deletingTrackId = null;
        Flux::modal('delete-confirm-modal')->close();
    }

    public function closeModal(): void
    {
        $this->resetForm();
        Flux::modal('track-modal')->close();
    }

    private function resetForm(): void
    {
        $this->reset([
            'release_id', 'title', 'slug', 'coverFile', 'duration',
            'description', 'position', 'existingCoverPath', 'editingTrackId',
        ]);
        $this->resetValidation();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[On('links-managed')]
    public function refresh()
    {
        // trigger re-render
    }

    public function render()
    {
        $search = str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'ü', 'ñ', 'Á', 'É', 'Í', 'Ó', 'Ú', 'Ü', 'Ñ'],
            ['a', 'e', 'i', 'o', 'u', 'u', 'n', 'a', 'e', 'i', 'o', 'u', 'u', 'n'],
            mb_strtolower($this->search, 'UTF-8')
        );

        $tracks = Track::query()
            ->select('tracks.*')
            ->leftJoin('releases', 'tracks.release_id', '=', 'releases.id')
            ->with('release')
            ->when($this->search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereRaw("TRANSLATE(LOWER(tracks.title), 'áéíóúüñÁÉÍÓÚÜÑ', 'aeiouunAEIOUUN') ILIKE ?", ['%'.$search.'%'])
                      ->orWhereRaw("TRANSLATE(LOWER(releases.title), 'áéíóúüñÁÉÍÓÚÜÑ', 'aeiouunAEIOUUN') ILIKE ?", ['%'.$search.'%']);
                });
            })
            ->when($this->release_id, function ($query) {
                $query->where('tracks.release_id', $this->release_id);
            })
            ->orderByDesc('releases.release_date')
            ->orderBy('tracks.position', 'asc')
            ->orderByDesc('tracks.id')
            ->paginate(10);

        return view('livewire.admin.tracks', [
            'tracks' => $tracks,
            'releases' => Release::orderBy('title')->get(),
        ]);
    }
}
