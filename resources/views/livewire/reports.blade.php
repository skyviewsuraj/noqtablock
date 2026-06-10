<div>
    <h2 class="text-2xl font-bold text-gray-900 mb-6">{{ __('app.reports') }} (Daily Loading)</h2>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm whitespace-nowrap text-start">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">CN Number</th>
                        <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.customer_label') }}</th>
                        <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Total Qty</th>
                        <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.amount') }}</th>
                        <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('app.status') }}</th>
                        <th class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase tracking-wider">Print</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($orders as $order)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-bold text-gray-900">{{ $order->credit_note_number }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td class="px-6 py-4">{{ app()->getLocale() == 'ar' ? ($order->customer->name_ar ?? $order->customer->name) : $order->customer->name }}</td>
                        <td class="px-6 py-4 font-bold">{{ $order->items->sum('quantity') }}</td>
                        <td class="px-6 py-4 font-medium text-emerald-600">{{ number_format($order->total_amount, 2) }} {{ __('app.sar') }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('credit-notes.print', $order->id) }}" target="_blank" class="text-emerald-600 hover:text-emerald-800 font-medium hover:underline">View/Print</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
