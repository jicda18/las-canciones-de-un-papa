<?php

namespace App\Livewire\Admin;

use App\Models\Store;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app', ['title' => 'Plataformas'])]
#[Title('Plataformas')]
class Stores extends Component
{
    use WithFileUploads;
    use WithPagination;

    public ?int $editingStoreId = null;

    public ?int $deletingStoreId = null;

    public string $search = '';

    #[Rule('required|string|max:255')]
    public string $name = '';

    #[Rule('nullable|image|max:2048')]
    public $logoFile = null;

    #[Rule('required|string|url|max:255')]
    public string $artistUrl = '';

    #[Rule('required|integer|min:0')]
    public int $position = 0;

    public string $existingLogoPath = '';

    public function openCreate(): void
    {
        $this->resetForm();
        Flux::modal('store-modal')->show();
    }

    public function openEdit(Store $store): void
    {
        $this->resetForm();
        $this->editingStoreId = $store->id;
        $this->name = $store->name;
        $this->artistUrl = $store->artist_url;
        $this->position = $store->position;
        $this->existingLogoPath = $store->logo_path;
        Flux::modal('store-modal')->show();
    }

    public function save(): void
    {
        $this->validate();

        $logoPath = $this->existingLogoPath;

        if ($this->logoFile) {
            if ($this->editingStoreId && $this->existingLogoPath && ! filter_var($this->existingLogoPath, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($this->existingLogoPath);
            }

            $logoPath = $this->logoFile->store('stores', 'public');
        }

        if ($this->editingStoreId) {
            $store = Store::findOrFail($this->editingStoreId);
            $store->update([
                'name' => $this->name,
                'logo_path' => $logoPath,
                'artist_url' => $this->artistUrl,
                'position' => $this->position,
            ]);
        } else {
            Store::create([
                'name' => $this->name,
                'logo_path' => $logoPath ?: '',
                'artist_url' => $this->artistUrl,
                'position' => $this->position,
            ]);
        }

        $this->closeModal();
        $this->dispatch('store-saved');
    }

    public function confirmDelete(int $storeId): void
    {
        $this->deletingStoreId = $storeId;
        Flux::modal('delete-confirm-modal')->show();
    }

    public function delete(): void
    {
        $store = Store::findOrFail($this->deletingStoreId);

        if ($store->logo_path && ! filter_var($store->logo_path, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($store->logo_path);
        }

        $store->delete();

        $this->cancelDelete();
    }

    public function cancelDelete(): void
    {
        $this->deletingStoreId = null;
        Flux::modal('delete-confirm-modal')->close();
    }

    public function closeModal(): void
    {
        $this->resetForm();
        Flux::modal('store-modal')->close();
    }

    private function resetForm(): void
    {
        $this->reset(['name', 'logoFile', 'artistUrl', 'position', 'existingLogoPath', 'editingStoreId']);
        $this->resetValidation();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $search = str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'ü', 'ñ', 'Á', 'É', 'Í', 'Ó', 'Ú', 'Ü', 'Ñ'],
            ['a', 'e', 'i', 'o', 'u', 'u', 'n', 'a', 'e', 'i', 'o', 'u', 'u', 'n'],
            mb_strtolower($this->search, 'UTF-8')
        );

        $stores = Store::query()
            ->when($this->search, function ($query) use ($search) {
                $query->whereRaw("TRANSLATE(LOWER(name), 'áéíóúüñÁÉÍÓÚÜÑ', 'aeiouunAEIOUUN') ILIKE ?", ['%'.$search.'%']);
            })
            ->orderBy('position')
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.admin.stores', [
            'stores' => $stores,
        ]);
    }
}
