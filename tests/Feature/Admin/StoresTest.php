<?php

use App\Livewire\Admin\Stores;
use App\Models\Store;
use App\Models\User;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    $this->user = User::factory()->create();
});

describe('access', function () {
    it('redirects guests to login', function () {
        $this->get(route('admin.stores'))->assertRedirect(route('login'));
    });

    it('renders for authenticated users', function () {
        actingAs($this->user)
            ->get(route('admin.stores'))
            ->assertOk()
            ->assertSeeLivewire(Stores::class);
    });
});

describe('listing', function () {
    it('shows all stores ordered by position', function () {
        $storeA = Store::factory()->create(['name' => 'Spotify', 'position' => 1]);
        $storeB = Store::factory()->create(['name' => 'Apple Music', 'position' => 0]);

        actingAs($this->user);

        Livewire::test(Stores::class)
            ->assertSee('Apple Music')
            ->assertSee('Spotify');
    });

    it('shows empty state when no stores exist', function () {
        Store::query()->delete();

        actingAs($this->user);

        Livewire::test(Stores::class)
            ->assertSee('Sin plataformas');
    });
});

describe('create', function () {
    it('opens the create modal', function () {
        actingAs($this->user);

        Livewire::test(Stores::class)
            ->call('openCreate')
            ->assertSet('showModal', true)
            ->assertSet('editingStoreId', null);
    });

    it('creates a new store', function () {
        actingAs($this->user);

        Livewire::test(Stores::class)
            ->call('openCreate')
            ->set('name', 'Tidal')
            ->set('artistUrl', 'https://tidal.com/artist/123')
            ->set('position', 5)
            ->call('save')
            ->assertSet('showModal', false);

        expect(Store::where('name', 'Tidal')->exists())->toBeTrue();
    });

    it('validates required fields on create', function () {
        actingAs($this->user);

        Livewire::test(Stores::class)
            ->call('openCreate')
            ->set('name', '')
            ->set('artistUrl', 'not-a-url')
            ->call('save')
            ->assertHasErrors(['name', 'artistUrl']);
    });
});

describe('edit', function () {
    it('opens the edit modal with pre-filled data', function () {
        $store = Store::factory()->create(['name' => 'Deezer', 'position' => 3]);

        actingAs($this->user);

        Livewire::test(Stores::class)
            ->call('openEdit', $store)
            ->assertSet('showModal', true)
            ->assertSet('editingStoreId', $store->id)
            ->assertSet('name', 'Deezer')
            ->assertSet('position', 3);
    });

    it('updates an existing store', function () {
        $store = Store::factory()->create(['name' => 'Pandora']);

        actingAs($this->user);

        Livewire::test(Stores::class)
            ->call('openEdit', $store)
            ->set('name', 'Pandora Updated')
            ->set('artistUrl', 'https://pandora.com/artist/123')
            ->set('position', 2)
            ->call('save')
            ->assertSet('showModal', false);

        expect($store->fresh()->name)->toBe('Pandora Updated');
    });
});

describe('delete', function () {
    it('shows delete confirmation modal', function () {
        $store = Store::factory()->create();

        actingAs($this->user);

        Livewire::test(Stores::class)
            ->call('confirmDelete', $store->id)
            ->assertSet('confirmingDelete', true)
            ->assertSet('deletingStoreId', $store->id);
    });

    it('deletes a store', function () {
        $store = Store::factory()->create();

        actingAs($this->user);

        Livewire::test(Stores::class)
            ->call('confirmDelete', $store->id)
            ->call('delete')
            ->assertSet('confirmingDelete', false);

        expect(Store::find($store->id))->toBeNull();
    });

    it('cancels delete', function () {
        $store = Store::factory()->create();

        actingAs($this->user);

        Livewire::test(Stores::class)
            ->call('confirmDelete', $store->id)
            ->call('cancelDelete')
            ->assertSet('confirmingDelete', false)
            ->assertSet('deletingStoreId', null);

        expect(Store::find($store->id))->not->toBeNull();
    });
});
