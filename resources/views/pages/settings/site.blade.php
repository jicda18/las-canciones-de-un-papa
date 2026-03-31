<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Configuración del Sitio')] class extends Component {
    public string $google_analytics_id = '';

    public function mount(): void
    {
        $this->google_analytics_id = Setting::where('key', 'google_analytics_id')->value('value') ?? '';
    }

    public function save(): void
    {
        $this->validate([
            'google_analytics_id' => ['nullable', 'string', 'max:255'],
        ]);

        Setting::updateOrCreate(
            ['key' => 'google_analytics_id'],
            ['value' => $this->google_analytics_id]
        );

        Cache::forget('setting.google_analytics_id');

        $this->dispatch('saved');
    }
}; ?>

<section class="max-w-3xl mx-auto w-full py-6">
    @include('partials.settings-heading')

    <flux:heading class="sr-only">{{ __('Ajustes del Sitio') }}</flux:heading>

    <div class="space-y-12">
        <section class="w-full">
            <flux:heading size="lg">{{ __('Ajustes del Sitio') }}</flux:heading>
            <flux:subheading>{{ __('Actualiza la configuración global del proyecto público.') }}</flux:subheading>
        <form wire:submit="save" class="mt-6 space-y-6">
            <flux:input
                wire:model="google_analytics_id"
                label="{{ __('Google Analytics (Measurement ID)') }}"
                placeholder="Ej. G-XXXXXXXXXX"
                type="text"
                required="false"
            />

            <div class="flex items-center gap-4">
                <flux:button variant="primary" type="submit" class="w-full sm:w-auto cursor-pointer!">
                    {{ __('Guardar cambios') }}
                </flux:button>
                
                <x-action-message class="me-3" on="saved">
                    {{ __('Guardado.') }}
                </x-action-message>
            </div>
        </form>
        </section>
    </div>
</section>
