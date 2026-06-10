<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Customer;

class Customers extends Component
{
    public $search = '';
    public $isOpen = false;
    public $customer_id, $name, $name_ar, $mobile, $vat_number, $id_number, $city, $area, $address, $notes;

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
        $this->customer_id = '';
        $this->name = '';
        $this->name_ar = '';
        $this->mobile = '';
        $this->vat_number = '';
        $this->id_number = '';
        $this->city = '';
        $this->area = '';
        $this->address = '';
        $this->notes = '';
    }

    public function store()
    {
        $this->validate([
            'name' => 'required',
            'mobile' => 'required',
        ]);

        Customer::updateOrCreate(['id' => $this->customer_id], [
            'name' => $this->name,
            'name_ar' => $this->name_ar,
            'mobile' => $this->mobile,
            'vat_number' => $this->vat_number,
            'id_number' => $this->id_number,
            'city' => $this->city,
            'area' => $this->area,
            'address' => $this->address,
            'notes' => $this->notes,
        ]);

        session()->flash('message', $this->customer_id ? 'Customer Updated Successfully.' : 'Customer Created Successfully.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        $this->customer_id = $id;
        $this->name = $customer->name;
        $this->name_ar = $customer->name_ar;
        $this->mobile = $customer->mobile;
        $this->vat_number = $customer->vat_number;
        $this->id_number = $customer->id_number;
        $this->city = $customer->city;
        $this->area = $customer->area;
        $this->address = $customer->address;
        $this->notes = $customer->notes;
    
        $this->openModal();
    }

    public function delete($id)
    {
        Customer::find($id)->delete();
        session()->flash('message', 'Customer Deleted Successfully.');
    }

    public function render()
    {
        $customers = Customer::where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('name_ar', 'like', '%'.$this->search.'%')
                        ->orWhere('mobile', 'like', '%'.$this->search.'%')
                        ->get();

        return view('livewire.customers', compact('customers'))->layout('layouts.app');
    }
}
