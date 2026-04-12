<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserManagement extends Component
{
    use WithPagination;

    public $search = '';
    
    public $showCreateModal = false;
    public $showEditModal = false;

    // Form inputs
    public $userId;
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $selectedRole = 'admin';
    public $selectedPermissions = [];

    protected $listeners = ['refreshUsers' => '$refresh'];

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($this->userId)],
            'selectedRole' => 'required|exists:roles,name',
            'selectedPermissions' => 'array'
        ];

        if ($this->showCreateModal) {
            $rules['password'] = 'required|min:8|confirmed';
        }

        return $rules;
    }

    public function mount()
    {
        if (!auth()->user()->hasRole('super-admin')) {
            abort(403, 'Unauthorized action.');
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetValidation();
        $this->reset(['userId', 'name', 'email', 'password', 'password_confirmation', 'selectedRole', 'selectedPermissions']);
        $this->showCreateModal = true;
    }

    public function createAdmin()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $user->assignRole($this->selectedRole);
        $user->syncPermissions($this->selectedPermissions);

        $this->showCreateModal = false;
        session()->flash('success', 'Admin user created successfully.');
    }

    public function editAdmin($id)
    {
        $this->resetValidation();
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->selectedRole = $user->roles->first()->name ?? 'admin';
        $this->selectedPermissions = $user->permissions->pluck('name')->toArray();
        
        $this->showEditModal = true;
    }

    public function updateAdmin()
    {
        $this->validate();

        $user = User::findOrFail($this->userId);
        
        // Prevent modifying self to avoid accidental lockouts
        if (auth()->id() === $user->id && $this->selectedRole !== 'super-admin') {
            session()->flash('error', 'You cannot demote yourself.');
            return;
        }

        $user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        if (!empty($this->password)) {
            $this->validate(['password' => 'min:8|confirmed']);
            $user->update(['password' => Hash::make($this->password)]);
        }

        $user->syncRoles([$this->selectedRole]);
        $user->syncPermissions($this->selectedPermissions);

        $this->showEditModal = false;
        session()->flash('success', 'Admin user updated successfully.');
    }

    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        
        if (auth()->id() === $user->id) {
            session()->flash('error', 'You cannot suspend your own account.');
            return;
        }

        $user->update([
            'is_active' => !$user->is_active
        ]);

        session()->flash('success', 'User status updated successfully.');
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        if (auth()->id() === $user->id) {
            session()->flash('error', 'You cannot delete yourself.');
            return;
        }

        $user->delete();
        session()->flash('success', 'Admin user deleted successfully.');
    }

    public function render()
    {
        $admins = User::whereHas('roles', function($q) {
                $q->whereIn('name', ['admin', 'super-admin']);
            })
            ->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        $roles = Role::whereIn('name', ['admin', 'super-admin'])->get();
        $permissions = Permission::all();

        return view('livewire.admin.user-management', [
            'admins' => $admins,
            'roles' => $roles,
            'permissions' => $permissions
        ])->layout('layouts.admin');
    }
}
