<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\LoadingOrder;
use App\Models\Inventory;

class Dashboard extends Component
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
        $branchId = session('active_branch_id');
        
        $todayOrders = LoadingOrder::where('branch_id', $branchId)
                        ->whereDate('created_at', today())
                        ->with('items')
                        ->get();

        $todayRevenue = $todayOrders->sum('total_amount');
        $todayQty = $todayOrders->sum(function($order) {
            return $order->items->sum('quantity');
        });
        
        $stock = Inventory::where('branch_id', $branchId)->sum('available_stock');

        // Fetching recent orders
        $recentOrders = LoadingOrder::where('branch_id', $branchId)
                            ->with('customer')
                            ->latest()
                            ->take(6)
                            ->get();

        return view('livewire.dashboard', compact('todayOrders', 'todayRevenue', 'todayQty', 'stock', 'recentOrders'))->layout('layouts.app');
    }
}
