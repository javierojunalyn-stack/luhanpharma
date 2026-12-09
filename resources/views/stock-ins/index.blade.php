<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Stock-In (Inventory)</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                {{ session('error') }}
            </div>
        @endif

        <a href="{{ route('stock-ins.create') }}"
           class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">
            + Record Delivery
        </a>

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Date Received</th>
                        <th class="p-3">Medicine</th>
                        <th class="p-3">Supplier</th>
                        <th class="p-3">Quantity</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stockIns as $stockIn)
                        <tr class="border-t">
                            <td class="p-3">{{ $stockIn->date_received->format('M d, Y') }}</td>
                            <td class="p-3">{{ $stockIn->medicine->name }}</td>
                            <td class="p-3">{{ $stockIn->supplier?->name ?? '-' }}</td>
                            <td class="p-3">{{ $stockIn->quantity }}</td>
                            <td class="p-3 flex gap-3">
                                <a href="{{ route('stock-ins.edit', $stockIn) }}"
                                   class="text-blue-600">Edit</a>
                                <form method="POST"
                                      action="{{ route('stock-ins.destroy', $stockIn) }}"
                                      onsubmit="return confirm('Buburahin ang record at babawasan ang stock. Sigurado ka ba?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-3 text-center">Wala pang naka-record na delivery.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $stockIns->links() }}</div>
    </div>
</x-app-layout>