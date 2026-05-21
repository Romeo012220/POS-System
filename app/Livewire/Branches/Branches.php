<?php

namespace App\Livewire\Branches;

use Livewire\Component;
use App\Models\Branch;

class Branches extends Component
{
    public $showCreateBranchModal = false;

    public $name, $address;

    public $branches = [];

    public function mount()
    {
        $this->loadBranches();
    }

    public function loadBranches()
    {
        $this->branches = Branch::latest()->get();
    }

    public function saveBranch()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
        ]);

        Branch::create([
            'name' => $this->name,
            'address' => $this->address,
        ]);

        $this->reset(['name', 'address', 'showCreateBranchModal']);

        $this->loadBranches();

        session()->flash('success', 'Branch created successfully!');
    }

public function render()
{
    return view('livewire.branches.branch', [
        'branches' => Branch::latest()->get()
    ]);
}
}