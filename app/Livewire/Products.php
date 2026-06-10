<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Inventory;

class Products extends Component
{
    public $isOpen = false;
    public $isStockModalOpen = false;
    public $product_id, $product_code, $name, $name_ar, $unit, $price, $status;
    public $search = '';
    
    public $stock_product_id, $stock_product_name, $current_stock, $stock_adjustment;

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
        $this->product_id = '';
        $this->product_code = '';
        $this->name = '';
        $this->name_ar = '';
        $this->unit = 'pcs';
        $this->price = '';
        $this->status = 'active';
    }

    public function store()
    {
        $this->validate([
            'product_code' => 'required',
            'name' => 'required',
            'price' => 'required|numeric',
        ]);

        Product::updateOrCreate(['id' => $this->product_id], [
            'product_code' => $this->product_code,
            'name' => $this->name,
            'name_ar' => $this->name_ar,
            'unit' => $this->unit,
            'price' => $this->price,
            'status' => $this->status ?? 'active',
        ]);

        session()->flash('message', $this->product_id ? 'Product Updated Successfully.' : 'Product Created Successfully.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $this->product_id = $id;
        $this->product_code = $product->product_code;
        $this->name = $product->name;
        $this->name_ar = $product->name_ar;
        $this->unit = $product->unit;
        $this->price = $product->price;
        $this->status = $product->status;
    
        $this->openModal();
    }

    public function delete($id)
    {
        Product::find($id)->delete();
        session()->flash('message', 'Product Deleted Successfully.');
    }

    public function openStockModal($productId)
    {
        $product = Product::findOrFail($productId);
        $this->stock_product_id = $productId;
        $this->stock_product_name = app()->getLocale() == 'ar' ? ($product->name_ar ?? $product->name) : $product->name;
        $inventory = Inventory::where('branch_id', session('active_branch_id'))->where('product_id', $productId)->first();
        $this->current_stock = $inventory ? $inventory->available_stock : 0;
        $this->stock_adjustment = '';
        $this->isStockModalOpen = true;
    }

    public function closeStockModal()
    {
        $this->isStockModalOpen = false;
    }

    public function updateStock()
    {
        $this->validate([
            'stock_adjustment' => 'required|numeric',
        ]);

        $inventory = Inventory::firstOrNew([
            'branch_id' => session('active_branch_id'),
            'product_id' => $this->stock_product_id
        ]);
        
        $inventory->available_stock = $inventory->available_stock + $this->stock_adjustment;
        $inventory->save();

        session()->flash('message', 'Stock Updated Successfully.');

        $this->closeStockModal();
    }

    public function render()
    {
        $products = Product::where('name', 'like', '%'.$this->search.'%')->orWhere('product_code', 'like', '%'.$this->search.'%')->get();
        $inventories = Inventory::where('branch_id', session('active_branch_id'))->get()->keyBy('product_id');

        return view('livewire.products', compact('products', 'inventories'))->layout('layouts.app');
    }
}
