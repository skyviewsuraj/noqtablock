<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Driver;

class Drivers extends Component
{
    public $isOpen = false;
    public $driver_id, $name, $name_ar, $mobile, $vehicle_number, $vehicle_type, $status;
    public $search = '';

    public function mount()
    {
        if (!session('active_branch_id')) {
            $this->redirectRoute('branch.select');
            return;
        }
    }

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
        $this->driver_id = '';
        $this->name = '';
        $this->name_ar = '';
        $this->mobile = '';
        $this->vehicle_number = '';
        $this->vehicle_type = '';
        $this->status = 'active';
    }

    public function store()
    {
        $this->validate([
            'name' => 'required',
            'mobile' => 'required',
            'vehicle_number' => 'required',
        ]);

        Driver::updateOrCreate(['id' => $this->driver_id], [
            'branch_id' => session('active_branch_id'),
            'name' => $this->name,
            'name_ar' => $this->name_ar,
            'mobile' => $this->mobile,
            'vehicle_number' => $this->vehicle_number,
            'vehicle_type' => $this->vehicle_type,
            'status' => $this->status ?? 'active',
        ]);

        session()->flash('message', $this->driver_id ? 'Driver Updated Successfully.' : 'Driver Created Successfully.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $driver = Driver::findOrFail($id);
        $this->driver_id = $id;
        $this->name = $driver->name;
        $this->name_ar = $driver->name_ar;
        $this->mobile = $driver->mobile;
        $this->vehicle_number = $driver->vehicle_number;
        $this->vehicle_type = $driver->vehicle_type;
        $this->status = $driver->status;
    
        $this->openModal();
    }

    public function delete($id)
    {
        Driver::find($id)->delete();
        session()->flash('message', 'Driver Deleted Successfully.');
    }

    public function render()
    {
        $drivers = Driver::where('branch_id', session('active_branch_id'))
                        ->where(function($q) {
                            $q->where('name', 'like', '%'.$this->search.'%')
                              ->orWhere('mobile', 'like', '%'.$this->search.'%')
                              ->orWhere('vehicle_number', 'like', '%'.$this->search.'%');
                        })->get();
        return view('livewire.drivers', compact('drivers'))->layout('layouts.app');
    }
}
