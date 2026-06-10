<div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Form Area -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Step 1: Customer -->
            <div class="bg-white p-6 rounded-xl shadow-[0_2px_10px_-3px_rgba(6,81,237,0.1)] border border-gray-100">
                <div class="flex items-center mb-4">
                    <span class="bg-emerald-100 text-emerald-700 w-8 h-8 rounded-full flex items-center justify-center mr-3 font-bold">1</span>
                    <h3 class="text-lg font-bold text-gray-900">Customer</h3>
                </div>
                
                <div class="flex flex-col md:flex-row gap-4 mb-2 relative">
                    <div class="flex-1">
                        <label class="block text-sm text-gray-500 mb-1">Search Customer...</label>
                        <input type="text" wire:model.live.debounce.300ms="search_customer" class="w-full form-input rounded-md border-gray-200 focus:border-emerald-500 py-2.5 shadow-sm" placeholder="Search by name or mobile...">
                        
                        @if($this->customers && count($this->customers) > 0)
                            <div class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-md shadow-lg overflow-hidden">
                                @foreach($this->customers as $customer)
                                    <div wire:click="$set('selected_customer_id', {{ $customer->id }}); $set('search_customer', '');" 
                                         class="p-3 border-b hover:bg-gray-50 cursor-pointer">
                                        <span class="font-bold text-gray-900">{{ $customer->name }}</span> - <span class="text-gray-500">{{ $customer->mobile }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if($selected_customer_id)
                            @php
                                $selected_cust = \App\Models\Customer::find($selected_customer_id);
                            @endphp
                            @if($selected_cust)
                            <div class="mt-2 text-sm text-emerald-700 font-medium">
                                Selected: {{ $selected_cust->name }} ({{ $selected_cust->mobile }})
                                <button type="button" wire:click="$set('selected_customer_id', null)" class="ml-2 text-red-500 hover:text-red-700">&times; clear</button>
                            </div>
                            @endif
                        @endif
                    </div>
                    <div class="w-full md:w-auto flex items-end">
                        <a href="{{ route('customers.index') }}" class="w-full md:w-auto h-11 px-6 border border-gray-300 text-gray-700 rounded-md flex items-center justify-center hover:bg-gray-50 transition-colors shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Add New Customer
                        </a>
                    </div>
                </div>
            </div>

            <!-- Step 2: Product -->
            <div class="bg-white p-6 rounded-xl shadow-[0_2px_10px_-3px_rgba(6,81,237,0.1)] border border-gray-100">
                <div class="flex items-center mb-6">
                    <span class="bg-emerald-100 text-emerald-700 w-8 h-8 rounded-full flex items-center justify-center mr-3 font-bold">2</span>
                    <h3 class="text-lg font-bold text-gray-900">Select Block Type</h3>
                </div>
                
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($products as $product)
                        @php
                            $inventory = $inventories->get($product->id);
                            $stock = $inventory ? $inventory->available_stock : 0;
                        @endphp
                        <button wire:click="selectProduct({{ $product->id }})" type="button"
                            class="p-4 rounded-xl border-2 text-left transition-all h-full flex flex-col justify-between {{ $selected_product_id == $product->id ? 'border-emerald-500 bg-emerald-50/50 shadow-sm' : 'border-gray-100 bg-gray-50 hover:border-emerald-300' }}">
                            <div>
                                <svg class="w-6 h-6 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                <div class="font-bold text-gray-900 leading-tight mb-2">{{ $product->name }}</div>
                            </div>
                            <div>
                                <div class="text-emerald-600 font-medium text-sm">SAR {{ number_format($product->price, 2) }} / {{ $product->unit }}</div>
                                <div class="text-xs text-gray-500 mt-1">Available: {{ number_format($stock) }}</div>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Step 3: Quantity & Driver -->
            <div class="bg-white p-6 rounded-xl shadow-[0_2px_10px_-3px_rgba(6,81,237,0.1)] border border-gray-100">
                
                <div class="mb-8">
                    <div class="flex items-center mb-4">
                        <span class="bg-emerald-100 text-emerald-700 w-8 h-8 rounded-full flex items-center justify-center mr-3 font-bold">3</span>
                        <h3 class="text-lg font-bold text-gray-900">Quantity</h3>
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex flex-wrap gap-2">
                            @foreach([1000, 2000, 3000, 4000, 5000] as $qty)
                                <button type="button" wire:click="setQuantity({{ $qty }})" 
                                    class="px-5 py-2.5 rounded-lg border font-medium text-sm transition-colors {{ $quantity == $qty ? 'bg-gray-800 border-gray-800 text-white' : 'bg-gray-50 border-gray-200 text-gray-700 hover:bg-gray-100' }}">
                                    {{ $qty }}
                                </button>
                            @endforeach
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-gray-500 font-medium text-sm">OR</span>
                            <input type="number" wire:model.live="quantity" class="w-32 form-input rounded-lg border-gray-200 focus:border-emerald-500 py-2.5 shadow-sm" placeholder="Custom">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center mb-4">
                        <span class="bg-emerald-100 text-emerald-700 w-8 h-8 rounded-full flex items-center justify-center mr-3 font-bold">4</span>
                        <h3 class="text-lg font-bold text-gray-900">Driver</h3>
                    </div>
                    <select wire:model="selected_driver_id" class="w-full md:w-1/2 form-select rounded-lg border-gray-200 focus:border-emerald-500 py-2.5 shadow-sm">
                        <option value="">Select a driver...</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}">{{ $driver->name }} ({{ $driver->vehicle_number }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Summary Area -->
        <div class="space-y-6">
            <div class="bg-[#1e293b] p-6 rounded-2xl shadow-lg border border-slate-700 sticky top-6 text-white pb-6">
                <h3 class="text-xl font-bold mb-6 flex items-center border-b border-slate-700 pb-4 text-white">
                    <svg class="w-6 h-6 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Order Summary
                </h3>

                @if($errors->any())
                    <div class="bg-red-900/50 border border-red-500/50 text-red-200 p-3 rounded-lg mb-6 text-sm">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @if($selected_customer_id)
                <div class="flex items-center gap-3 bg-slate-800/50 p-4 rounded-xl mb-6">
                    <div class="w-10 h-10 rounded-full bg-slate-700 flex items-center justify-center text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div>
                        <div class="text-xs text-slate-400">Customer</div>
                        @php
                            $c = \App\Models\Customer::find($selected_customer_id);
                        @endphp
                        <div class="font-bold text-white">{{ $c ? $c->name : '' }}</div>
                    </div>
                </div>
                @endif

                <div class="space-y-4 mb-6 relative">
                    
                    @php
                        $selected_product = $selected_product_id ? collect($products)->firstWhere('id', $selected_product_id) : null;
                        $subtotal = $selected_product ? $selected_product->price * ($quantity ?: 0) : 0;
                        $vat = $subtotal * 0.15;
                        $total = $subtotal + $vat;
                    @endphp

                    @if($selected_product && $quantity)
                    <div class="flex justify-between items-start pt-2">
                        <div>
                            <div class="text-slate-300 font-medium">{{ $selected_product->name }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-white">{{ number_format($quantity) }} x SAR {{ number_format($selected_product->price, 2) }}</div>
                        </div>
                    </div>
                    @else
                    <div class="text-slate-500 text-sm text-center py-4 border border-dashed border-slate-700 rounded-lg mb-4">
                        Select a block type and quantity.
                    </div>
                    @endif

                    <div class="border-t border-slate-700/80 my-4"></div>

                    <div class="flex justify-between text-sm">
                        <span class="text-slate-400">Subtotal</span>
                        <span class="text-white">SAR {{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-400">VAT (15%)</span>
                        <span class="text-white">SAR {{ number_format($vat, 2) }}</span>
                    </div>
                    
                    <div class="border-t border-slate-700/80 my-4"></div>

                    <div class="flex justify-between items-end pt-2">
                        <div class="text-slate-400 leading-tight">Total<br>Amount</div>
                        <div class="font-bold text-3xl text-[#10b981] tracking-tight">SAR {{ number_format($total, 2) }}</div>
                    </div>
                </div>

                <div class="mt-8">
                    @php
                       $is_ready_to_load = $selected_customer_id && $selected_product_id && $quantity > 0 && $selected_driver_id;
                    @endphp
                    <button wire:click="confirmOrder" wire:loading.attr="disabled"
                        class="w-full font-bold py-4 rounded-xl transition-colors
                               {{ $is_ready_to_load ? 'bg-slate-700 hover:bg-slate-600 text-white shadow-md' : 'bg-slate-800 text-slate-500 cursor-not-allowed' }}">
                        <span wire:loading.remove wire:target="confirmOrder">Confirm Order</span>
                        <span wire:loading wire:target="confirmOrder">Processing...</span>
                    </button>
                    <!-- Loading order success/error indicator -->
                    @error('inventory') <div class="text-red-400 text-xs text-center mt-3">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    </div>
</div>
