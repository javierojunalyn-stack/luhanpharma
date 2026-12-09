<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Medicine</h2>
    </x-slot>

    <div class="py-8 max-w-xl mx-auto px-4">
        <form method="POST" action="{{ route('medicines.update', $medicine) }}"
              class="bg-white p-6 shadow rounded space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $medicine->name) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
                @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1">Category</label>
                <input type="text" name="category" value="{{ old('category', $medicine->category) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
                @error('category') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1">Price (₱)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $medicine->price) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
                @error('price') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1">Stock</label>
                <input type="number" name="stock" value="{{ old('stock', $medicine->stock) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
                @error('stock') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1">Expiry Date</label>
                <input type="date" name="expiry_date"
                       value="{{ old('expiry_date', $medicine->expiry_date->format('Y-m-d')) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
                @error('expiry_date') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1">Supplier</label>
                <select name="supplier_id" class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="">-- Piliin --</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}"
                            {{ old('supplier_id', $medicine->supplier_id) == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
                @error('supplier_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
            <a href="{{ route('medicines.index') }}" class="ml-2 text-gray-600">Cancel</a>
        </form>
    </div>
</x-app-layout>