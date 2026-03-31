<?php

namespace App\Livewire\Admin;

use App\Models\Link;
use App\Models\Store;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class LinksManager extends Component
{
    public string $modelType = '';

    public int $modelId = 0;

    public $store_id = '';

    public $url = '';

    public function mount() {}

    #[On('open-links-manager')]
    public function openLinksManager(int $id, string $type)
    {
        $this->modelId = $id;
        $this->modelType = 'App\\Models\\' . class_basename($type);
        $this->reset(['store_id', 'url']);
        $this->resetValidation();
        Flux::modal('links-manager-modal')->show();
    }

    public function save()
    {
        $this->validate([
            'store_id' => 'required|exists:stores,id',
            'url' => 'required|url',
        ]);

        $maxPosition = Link::where('linkable_type', $this->modelType)
            ->where('linkable_id', $this->modelId)
            ->max('position') ?? -1;

        Link::create([
            'store_id' => $this->store_id,
            'linkable_id' => $this->modelId,
            'linkable_type' => $this->modelType,
            'url' => $this->url,
            'position' => $maxPosition + 1,
        ]);

        $this->reset(['store_id', 'url']);
    }

    public function updateOrder(array $items)
    {
        foreach ($items as $item) {
            Link::where('id', $item['id'])->update(['position' => $item['position']]);
        }
    }

    public function deleteLink(int $linkId)
    {
        Link::findOrFail($linkId)->delete();
    }

    public function closeModal()
    {
        Flux::modal('links-manager-modal')->close();
        $this->dispatch('links-managed');
    }

    public function render()
    {
        $model = null;
        if ($this->modelType && $this->modelId) {
            $model = app($this->modelType)->find($this->modelId);
        }

        return view('livewire.admin.links-manager', [
            'model' => $model,
            'links' => $model ? $model->links()->with('store')->orderBy('position')->get() : collect(),
            'availableStores' => Store::orderBy('name')->get(),
        ]);
    }
}
