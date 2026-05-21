<?php

namespace App\Livewire\UserManagement;

use Livewire\Component;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagement extends Component
{
    public $name, $email, $role, $branch_id, $password;
    public $users = [], $branches = [];

    public $showCreateUserModal = false;

    public $isEditMode = false;
    public $editingUserId = null;

    public function mount()
    {
        $this->loadBranches();
        $this->loadUsers();
    }

    public function loadUsers()
    {
        $this->users = User::with('branch')->latest()->get();
    }

    public function loadBranches()
    {
        $this->branches = Branch::where('is_active', true)->latest()->get();
    }

    public function saveUser()
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($this->editingUserId),
            ],
            'role' => ['required'],
            'branch_id' => ['required', 'exists:branches,id'],
            'password' => $this->isEditMode ? ['nullable', 'min:6'] : ['required', 'min:6'],
        ]);

        $user = $this->isEditMode
            ? User::findOrFail($this->editingUserId)
            : new User();

        $user->name = $this->name;
        $user->email = $this->email;
        $user->role = $this->role;
        $user->branch_id = $this->branch_id;

        if (!$this->isEditMode) {
            $user->is_active = true;
        }

        if (!empty($this->password)) {
            $user->password = Hash::make($this->password);
        }

        $user->save();

        session()->flash('success',
            $this->isEditMode ? 'User updated successfully!' : 'User created successfully!'
        );

        $this->resetForm();
        $this->loadUsers();
    }

public function editUser($id)
{
    $this->resetForm(); // 🔥 important fix

    $user = User::findOrFail($id);

    $this->editingUserId = $user->id;
    $this->name = $user->name;
    $this->email = $user->email;
    $this->role = $user->role;
    $this->branch_id = $user->branch_id;

    $this->password = null;
    $this->isEditMode = true;
    $this->showCreateUserModal = true;
}

  

    public function resetForm()
    {
        $this->reset([
            'name',
            'email',
            'role',
            'branch_id',
            'password',
            'editingUserId',
            'isEditMode',
            'showCreateUserModal',
        ]);
    }

    public function render()
    {
        return view('livewire.UserManagement.user-management')
            ->layout('layouts.app');
    }

public function disableUser($id)
{
    $user = User::findOrFail($id);

    $user->is_active = !$user->is_active;
    $user->save();

    $this->users = User::with('branch')->latest()->get();

    session()->flash('success', 'User status updated successfully!');
}
}