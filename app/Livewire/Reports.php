<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LoadingOrder;

class Reports extends Component
{
    public function mount()
    {
        if (!session('active_branch_id')) {
            $this->redirectRoute('branch.select');
            return;
        }
    }

    public function render()
    {
        $orders = LoadingOrder::where('branch_id', session('active_branch_id'))
                    ->with(['customer', 'items'])
                    ->latest()
                    ->get();
                    
        return view('livewire.reports', compact('orders'))->layout('layouts.app');
    }
}
