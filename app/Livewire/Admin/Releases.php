<?php

namespace App\Livewire\Admin;

use App\Models\Release;
use Exception;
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

#[Layout('layouts.app', ['title' => 'Lanzamientos'])]
#[Title('Lanzamientos')]
class Releases extends Component
{
    use WithFileUploads;
    use WithPagination;

    public ?int $editingReleaseId = null;

    public ?int $deletingReleaseId = null;

    public string $search = '';

    public ?string $dateFrom = null;

    public ?string $dateTo = null;

    public string $title = '';

    public string $slug = '';

    public $coverFile = null;

    public ?string $release_date = null;

    public string $smart_link_url = '';

    public string $description = '';

    public string $existingCoverPath = '';

    public function openCreate(): void
    {
        $this->resetForm();
        Flux::modal('release-modal')->show();
    }

    public function openEdit(Release $release): void
    {
        $this->resetForm();
        $this->editingReleaseId = $release->id;
        $this->title = $release->title;
        $this->slug = $release->slug;
        $this->release_date = $release->release_date ? $release->release_date->format('Y-m-d') : null;
        $this->smart_link_url = $release->smart_link_url ?? '';
        $this->description = $release->description ?? '';
        $this->existingCoverPath = $release->cover_path ?? '';

        Flux::modal('release-modal')->show();
    }

    public function save(): void
    {
        $this->validate([
            'title' => 'required|string|max:255',
                'slug' => [
                    'nullable', 'string', 'max:255',
                    Rule::unique('releases', 'slug')->ignore($this->editingReleaseId),
                ],
            'coverFile' => 'nullable|image|max:10240',
            'release_date' => 'required|date',
            'smart_link_url' => 'nullable|string|url|max:255',
            'description' => 'nullable|string',
        ]);

        $coverPath = $this->existingCoverPath;

        if ($this->coverFile) {
            if ($this->editingReleaseId && $this->existingCoverPath && ! filter_var($this->existingCoverPath, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($this->existingCoverPath);
            }

            $newPath = ImageService::processAndStoreUpload($this->coverFile, 'releases');
            if ($newPath) {
                $coverPath = $newPath;
            }
        }

        $slug = $this->slug ?: Str::slug($this->title);

        if ($this->editingReleaseId) {
            $release = Release::findOrFail($this->editingReleaseId);
            $release->update([
                'title' => $this->title,
                'slug' => $slug,
                'cover_path' => $coverPath,
                'release_date' => $this->release_date,
                'smart_link_url' => $this->smart_link_url,
                'description' => $this->description,
            ]);
        } else {
            Release::create([
                'title' => $this->title,
                'slug' => $slug,
                'cover_path' => $coverPath ?: '',
                'release_date' => $this->release_date,
                'smart_link_url' => $this->smart_link_url,
                'description' => $this->description,
            ]);
        }

        $this->closeModal();
        $this->dispatch('release-saved');
    }

    public function confirmDelete(int $releaseId): void
    {
        $this->deletingReleaseId = $releaseId;
        Flux::modal('delete-confirm-modal')->show();
    }

    public function delete(): void
    {
        $release = Release::findOrFail($this->deletingReleaseId);

        if ($release->cover_path && ! filter_var($release->cover_path, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($release->cover_path);
        }

        $release->delete();

        $this->cancelDelete();
    }

    public function cancelDelete(): void
    {
        $this->deletingReleaseId = null;
        Flux::modal('delete-confirm-modal')->close();
    }

    public function closeModal(): void
    {
        $this->resetForm();
        Flux::modal('release-modal')->close();
    }

    private function resetForm(): void
    {
        $this->reset([
            'title', 'slug', 'coverFile', 'release_date',
            'smart_link_url', 'description', 'existingCoverPath', 'editingReleaseId',
        ]);
        $this->resetValidation();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedDateTo(): void
    {
        $this->resetPage();
    }

    #[On('links-managed')]
    public function refresh()
    {
        // just to trigger re-render and update counts
    }

    public function render()
    {
        $search = str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'ü', 'ñ', 'Á', 'É', 'Í', 'Ó', 'Ú', 'Ü', 'Ñ'],
            ['a', 'e', 'i', 'o', 'u', 'u', 'n', 'a', 'e', 'i', 'o', 'u', 'u', 'n'],
            mb_strtolower($this->search, 'UTF-8')
        );

        $releases = Release::query()
            ->when($this->search, function ($query) use ($search) {
                $query->whereRaw("TRANSLATE(LOWER(title), 'áéíóúüñÁÉÍÓÚÜÑ', 'aeiouunAEIOUUN') ILIKE ?", ['%'.$search.'%']);
            })
            ->when($this->dateFrom, function ($query) {
                $query->whereDate('release_date', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($query) {
                $query->whereDate('release_date', '<=', $this->dateTo);
            })
            ->orderByDesc('release_date')
            ->paginate(10);

        return view('livewire.admin.releases', [
            'releases' => $releases,
        ]);
    }
}
