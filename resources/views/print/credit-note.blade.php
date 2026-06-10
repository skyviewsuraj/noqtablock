<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credit Note - {{ $order->credit_note_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-gray-100 p-4 md:p-8">

    <div class="max-w-4xl mx-auto mb-4 no-print flex justify-between">
        <a href="{{ route('loading-orders.create') }}" class="px-4 py-2 bg-white border rounded shadow-sm text-gray-700 hover:bg-gray-50">العودة</a>
        <button onclick="window.print()" class="px-6 py-2 bg-emerald-600 text-white rounded font-bold shadow hover:bg-emerald-700">طباعة إشعار التحميل</button>
    </div>

    <div class="max-w-4xl mx-auto bg-white p-8 md:p-12 shadow-lg border border-gray-200">
        <!-- Header -->
        <div class="flex justify-between items-start border-b-2 border-gray-900 pb-6 mb-8">
            <div class="text-left" dir="ltr">
                <h1 class="text-3xl font-bold mb-1">{{ $order->branch->name }}</h1>
                <p class="text-sm">VAT No: {{ $order->branch->vat_number }}</p>
                <p class="text-sm">CR No: {{ $order->branch->cr_number }}</p>
            </div>
            
            <div class="text-center">
                <h2 class="text-2xl font-black mb-1 border-2 border-gray-900 px-4 py-1">إشعار تحميل / Credit Note</h2>
                <p class="font-bold font-mono"># {{ $order->credit_note_number }}</p>
            </div>

            <div class="text-right">
                <h1 class="text-3xl font-bold mb-1">{{ $order->branch->name_ar }}</h1>
                <p class="text-sm">الرقم الضريبي: {{ $order->branch->vat_number }}</p>
                <p class="text-sm">سجل تجاري: {{ $order->branch->cr_number }}</p>
            </div>
        </div>

        <!-- Meta -->
        <div class="grid grid-cols-2 gap-4 mb-8">
            <div class="border border-gray-200 p-4 rounded bg-gray-50">
                <h3 class="font-bold border-b pb-2 mb-2 text-emerald-800">بيانات العميل / Customer</h3>
                <p class="font-bold text-lg">{{ $order->customer->name_ar ?? $order->customer->name }}</p>
                <p class="text-sm">{{ $order->customer->mobile }}</p>
                <p class="text-sm font-mono mt-1">الرقم الضريبي: {{ $order->customer->vat_number ?? '-' }}</p>
            </div>
            <div class="border border-gray-200 p-4 rounded bg-gray-50">
                <h3 class="font-bold border-b pb-2 mb-2 text-emerald-800">يانات السائق / Driver</h3>
                <p class="font-bold text-lg">{{ $order->driver->name_ar ?? $order->driver->name }}</p>
                <p class="text-sm">رقم اللوحة: {{ $order->driver->vehicle_number }}</p>
                <p class="text-sm text-gray-500">التاريخ: {{ $order->created_at->format('Y-m-d H:i') }}</p>
            </div>
        </div>

        <!-- Items -->
        <table class="w-full mb-8 border-collapse border border-gray-300">
            <thead class="bg-gray-100 border-b border-gray-300 text-sm">
                <tr>
                    <th class="py-2 px-4 text-right border-l">البيان / Description</th>
                    <th class="py-2 px-4 text-center border-l">الكمية / QTY</th>
                    <th class="py-2 px-4 text-center border-l">السعر / Price</th>
                    <th class="py-2 px-4 text-left">الإجمالي / Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr class="border-b">
                    <td class="py-3 px-4 text-right border-l font-bold">{{ $item->product->name_ar ?? $item->product->name }}</td>
                    <td class="py-3 px-4 text-center border-l font-bold text-lg">{{ number_format($item->quantity) }}</td>
                    <td class="py-3 px-4 text-center border-l">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="py-3 px-4 text-left font-bold">{{ number_format($item->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Footer -->
        <div class="flex justify-between items-end mt-8">
            <div class="w-48 text-center pt-8 border-t border-gray-800">
                <p class="font-bold">توقيع المستلم</p>
                <p class="text-sm text-gray-500">Receiver Signature</p>
            </div>

            <!-- QR Code (Placeholder rendering, in Laravel use a package like simplesoftwareio/simple-qrcode) -->
            <div class="p-2 border bg-white shadow-sm">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode($qrData) }}" alt="ZATCA QR" />
            </div>

            <div class="w-64 border border-gray-300 p-4 bg-gray-50 rounded">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">المجموع / Subtotal:</span>
                    <span>{{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between mb-2 pb-2 border-b">
                    <span class="text-gray-600">الضريبة / VAT(15%):</span>
                    <span>{{ number_format($order->vat_amount, 2) }}</span>
                </div>
                <div class="flex justify-between font-bold text-xl text-emerald-800">
                    <span>الإجمالي / Total:</span>
                    <span>{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
