<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Driver;
use App\Models\LoadingOrder;
use App\Models\LoadingOrderItem;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CreateLoadingOrder extends Component
{
    public $branch_id;
    public $search_customer = '';
    public $selected_customer_id = null;
    
    public $products;
    public $selected_product_id = null;
    public $quantity = 0;
    
    public $drivers;
    public $selected_driver_id = null;

    public function mount()
    {
        if (!session('active_branch_id')) {
            $this->redirectRoute('branch.select');
            return;
        }
        $this->branch_id = session('active_branch_id');
        $this->products = Product::where('status', 'active')->get();
        $this->drivers = Driver::where('branch_id', $this->branch_id)->where('status', 'active')->get();
    }

    public function getCustomersProperty()
    {
        if (strlen($this->search_customer) < 2) return [];
        return Customer::where('name', 'like', '%' . $this->search_customer . '%')
            ->orWhere('mobile', 'like', '%' . $this->search_customer . '%')
            ->limit(5)->get();
    }

    public function selectProduct($id)
    {
        $this->selected_product_id = $id;
    }

    public function setQuantity($qty)
    {
        $this->quantity = (int)$qty;
    }

    public function confirmOrder()
    {
        $this->validate([
            'selected_customer_id' => 'required',
            'selected_product_id' => 'required',
            'selected_driver_id' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $product = Product::find($this->selected_product_id);
            $subtotal = $product->price * $this->quantity;
            $vat_amount = $subtotal * 0.15; // 15% Saudi VAT
            $total = $subtotal + $vat_amount;

            // 1. Check & Deduct Inventory
            $inventory = Inventory::where('branch_id', $this->branch_id)
                                  ->where('product_id', $product->id)->first();
                                  
            if(!$inventory || $inventory->available_stock < $this->quantity) {
                $this->addError('inventory', 'Not enough stock available.');
                return;
            }
            
            $inventory->decrement('available_stock', $this->quantity);

            // 2. Create Order
            $order = LoadingOrder::create([
                'branch_id' => $this->branch_id,
                'customer_id' => $this->selected_customer_id,
                'driver_id' => $this->selected_driver_id,
                'sales_rep_id' => Auth::id(),
                'status' => 'Pending',
                'subtotal' => $subtotal,
                'vat_amount' => $vat_amount,
                'total_amount' => $total,
            ]);

            // 3. Add Line Item
            LoadingOrderItem::create([
                'loading_order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $this->quantity,
                'unit_price' => $product->price,
                'total' => $subtotal,
            ]);

            // 4. Audit Log
            \DB::table('audit_logs')->insert([
                'user_id' => Auth::id(),
                'action' => 'ORDER_CREATED',
                'details' => 'Created Loading Order: ' . $order->credit_note_number,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('credit-notes.print', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            $this->addError('system', 'Error creating order: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $inventories = Inventory::where('branch_id', $this->branch_id)->get()->keyBy('product_id');
        return view('livewire.create-loading-order', compact('inventories'))->layout('layouts.app');
    }
}
