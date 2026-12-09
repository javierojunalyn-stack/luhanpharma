<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Receipt</h2>
    </x-slot>

    <div class="py-8 max-w-xl mx-auto px-4">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-6 shadow rounded">
            <h3 class="text-xl font-bold text-center mb-1">Pharmacy System</h3>
            <p class="text-center text-gray-500 mb-4">Sale #{{ $sale->id }}</p>

            <div class="text-sm text-gray-600 mb-4">
                <p>Date: {{ $sale->created_at->format('M d, Y h:i A') }}</p>
                <p>Cashier: {{ $sale->user->name }}</p>
                <p>Payment: {{ strtoupper($sale->payment_method) }}</p>
            </div>

            <table class="w-full text-left mb-4">
                <thead class="border-b">
                    <tr>
                        <th class="py-2">Item</th>
                        <th class="py-2">Qty</th>
                        <th class="py-2">Price</th>
                        <th class="py-2 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sale->items as $item)
                        <tr class="border-b">
                            <td class="py-2">{{ $item->medicine->name }}</td>
                            <td class="py-2">{{ $item->quantity }}</td>
                            <td class="py-2">₱{{ number_format($item->price, 2) }}</td>
                            <td class="py-2 text-right">₱{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p class="text-right text-lg font-bold">
                Total: ₱{{ number_format($sale->total, 2) }}
            </p>
        </div>

        <div class="mt-4 flex gap-3">
            <button onclick="window.print()" class="px-4 py-2 bg-gray-700 text-white rounded">Print</button>
            <a href="{{ route('sales.index') }}" class="px-4 py-2 text-gray-600">Back</a>
        </div>
    </div>
</x-app-layout>