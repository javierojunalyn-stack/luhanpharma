<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Sales</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('sales.create') }}"
           class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">
            + New Sale
        </a>

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Sale #</th>
                        <th class="p-3">Date</th>
                        <th class="p-3">Cashier</th>
                        <th class="p-3">Items</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Payment</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr class="border-t">
                            <td class="p-3">{{ $sale->id }}</td>
                            <td class="p-3">{{ $sale->created_at->format('M d, Y h:i A') }}</td>
                            <td class="p-3">{{ $sale->user->name }}</td>
                            <td class="p-3">{{ $sale->items_count }}</td>
                            <td class="p-3">₱{{ number_format($sale->total, 2) }}</td>
                            <td class="p-3">{{ strtoupper($sale->payment_method) }}</td>
                            <td class="p-3 flex gap-3">
                                <a href="{{ route('sales.show', $sale) }}" class="text-green-600">View</a>
                                <a href="{{ route('sales.edit', $sale) }}" class="text-blue-600">Edit</a>
                                <form method="POST" action="{{ route('sales.destroy', $sale) }}"
                                      onsubmit="return confirm('Buburahin ang benta at ibabalik ang stock. Sigurado ka ba?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-3 text-center">Wala pang benta.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $sales->links() }}</div>
    </div>
</x-app-layout>