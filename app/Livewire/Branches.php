<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Branch;

class Branches extends Component
{
    public $search = '';
    public $isOpen = false;
    public $branch_id, $name, $name_ar, $address, $phone, $cr_number, $vat_number;

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetInputFields()
    {
        $this->branch_id = '';
        $this->name = '';
        $this->name_ar = '';
        $this->address = '';
        $this->phone = '';
        $this->cr_number = '';
        $this->vat_number = '';
    }

    public function store()
    {
        $this->validate([
            'name' => 'required',
        ]);

        Branch::updateOrCreate(['id' => $this->branch_id], [
            'name' => $this->name,
            'name_ar' => $this->name_ar,
            'address' => $this->address,
            'phone' => $this->phone,
            'cr_number' => $this->cr_number,
            'vat_number' => $this->vat_number,
        ]);

        session()->flash('message', $this->branch_id ? 'Branch Updated Successfully.' : 'Branch Created Successfully.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $branch = Branch::findOrFail($id);
        $this->branch_id = $id;
        $this->name = $branch->name;
        $this->name_ar = $branch->name_ar;
        $this->address = $branch->address;
        $this->phone = $branch->phone;
        $this->cr_number = $branch->cr_number;
        $this->vat_number = $branch->vat_number;
    
        $this->openModal();
    }

    public function delete($id)
    {
        Branch::find($id)->delete();
        session()->flash('message', 'Branch Deleted Successfully.');
    }

    public function render()
    {
        $branches = Branch::where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('name_ar', 'like', '%'.$this->search.'%')
                        ->get();
        return view('livewire.branches', compact('branches'))->layout('layouts.app');
    }
}
