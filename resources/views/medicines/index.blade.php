<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Medicines</h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto px-4">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-4 gap-4">
            <a href="{{ route('medicines.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded">+ Add Medicine</a>

            <form method="GET" action="{{ route('medicines.index') }}" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search gamot..."
                       class="border border-gray-300 rounded px-3 py-2">
                <button class="px-4 py-2 bg-gray-700 text-white rounded">Search</button>
            </form>
        </div>

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Name</th>
                        <th class="p-3">Category</th>
                        <th class="p-3">Price</th>
                        <th class="p-3">Stock</th>
                        <th class="p-3">Expiry</th>
                        <th class="p-3">Supplier</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($medicines as $medicine)
                        <tr class="border-t">
                            <td class="p-3">{{ $medicine->name }}</td>
                            <td class="p-3">{{ $medicine->category }}</td>
                            <td class="p-3">₱{{ number_format($medicine->price, 2) }}</td>
                            <td class="p-3 {{ $medicine->stock < 10 ? 'text-red-600 font-semibold' : '' }}">
                                {{ $medicine->stock }}
                            </td>
                            <td class="p-3 {{ $medicine->expiry_date->isPast() ? 'text-red-600 font-semibold' : '' }}">
                                {{ $medicine->expiry_date->format('M d, Y') }}
                            </td>
                            <td class="p-3">{{ $medicine->supplier?->name ?? '-' }}</td>
                            <td class="p-3 flex gap-3">
                                <a href="{{ route('medicines.edit', $medicine) }}"
                                   class="text-blue-600">Edit</a>
                                <form method="POST"
                                      action="{{ route('medicines.destroy', $medicine) }}"
                                      onsubmit="return confirm('Sigurado ka bang buburahin?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-3 text-center">Walang gamot pa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $medicines->links() }}</div>
    </div>
</x-app-layout>