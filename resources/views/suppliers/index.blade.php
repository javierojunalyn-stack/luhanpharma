<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Suppliers</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('suppliers.create') }}"
           class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded">
            + Add Supplier
        </a>

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Name</th>
                        <th class="p-3">Contact</th>
                        <th class="p-3">Address</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr class="border-t">
                            <td class="p-3">{{ $supplier->name }}</td>
                            <td class="p-3">{{ $supplier->contact_number }}</td>
                            <td class="p-3">{{ $supplier->address }}</td>
                            <td class="p-3 flex gap-3">
                                <a href="{{ route('suppliers.edit', $supplier) }}"
                                   class="text-blue-600">Edit</a>
                                <form method="POST"
                                      action="{{ route('suppliers.destroy', $supplier) }}"
                                      onsubmit="return confirm('Sigurado ka bang buburahin?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-3 text-center">Walang supplier pa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $suppliers->links() }}</div>
    </div>
</x-app-layout>