<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Branch;

class SelectBranch extends Component
{
    public $branches;

    public function mount()
    {
        // For demo, list all. In reality, filter by user access.
        $this->branches = Branch::all();
    }

    public function setBranch($id)
    {
        session(['active_branch_id' => $id]);
        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.select-branch')->layout('layouts.guest');
    }
}
