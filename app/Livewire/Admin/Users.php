<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Flux\Flux;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Usuarios')]
class Users extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $userId = null;
    public string $name = '';
    public string $username = '';
    public string $email = '';
    public string $password = '';

    public bool $isEditing = false;
    public ?int $deletingUserId = null;

    protected $queryString = ['search'];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|min:3|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($this->userId)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->userId)],
        ];

        if (! $this->isEditing) {
            $rules['password'] = 'required|min:8';
        } else {
            $rules['password'] = 'nullable|min:8';
        }

        return $rules;
    }

    public function openCreate(): void
    {
        $this->resetValidation();
        $this->reset(['userId', 'name', 'username', 'email', 'password']);
        $this->isEditing = false;
        
        Flux::modal('user-modal')->show();
    }

    public function openEdit(int $id): void
    {
        $this->resetValidation();
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->password = '';
        $this->isEditing = true;
        
        Flux::modal('user-modal')->show();
    }

    public function closeModal(): void
    {
        Flux::modal('user-modal')->close();
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingUserId = $id;
        Flux::modal('delete-confirm-modal')->show();
    }

    public function cancelDelete(): void
    {
        $this->deletingUserId = null;
        Flux::modal('delete-confirm-modal')->close();
    }

    public function delete(): void
    {
        if (! $this->deletingUserId) {
            return;
        }

        // Validate not closing the last user
        if (User::count() <= 1) {
            session()->flash('error', 'No puedes eliminar el único usuario administrador del sistema.');
            Flux::modal('delete-confirm-modal')->close();
            return;
        }

        $user = User::findOrFail($this->deletingUserId);

        if (\Illuminate\Support\Facades\Auth::id() === $user->id) {
            session()->flash('error', 'No puedes eliminar tu propia cuenta mientras estás logueado.');
            Flux::modal('delete-confirm-modal')->close();
            return;
        }

        $user->delete();
        
        $this->deletingUserId = null;
        Flux::modal('delete-confirm-modal')->close();
    }

    public function save(): void
    {
        $validated = $this->validate();

        if ($this->isEditing) {
            $user = User::findOrFail($this->userId);
            if (! empty($validated['password'])) {
                $validated['password'] = Hash::make($validated['password']);
            } else {
                unset($validated['password']);
            }
            $user->update($validated);
        } else {
            $validated['password'] = Hash::make($validated['password']);
            User::create($validated);
        }

        $this->closeModal();
        $this->reset(['userId', 'name', 'username', 'email', 'password']);
    }

    public function render()
    {
        return view('livewire.admin.users', [
            'users' => User::query()
                ->when($this->search, function ($query) {
                    $query->where('name', 'ilike', '%' . $this->search . '%')
                          ->orWhere('email', 'ilike', '%' . $this->search . '%')
                          ->orWhere('username', 'ilike', '%' . $this->search . '%');
                })
                ->orderBy('name')
                ->paginate(10)
        ]);
    }
}
