<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Delivery Record</h2>
    </x-slot>

    <div class="py-8 max-w-xl mx-auto px-4">
        <form method="POST" action="{{ route('stock-ins.update', $stockIn) }}"
              class="bg-white p-6 shadow rounded space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1">Medicine</label>
                <select name="medicine_id" class="w-full border border-gray-300 rounded px-3 py-2">
                    @foreach ($medicines as $medicine)
                        <option value="{{ $medicine->id }}"
                            {{ old('medicine_id', $stockIn->medicine_id) == $medicine->id ? 'selected' : '' }}>
                            {{ $medicine->name }} (Stock: {{ $medicine->stock }})
                        </option>
                    @endforeach
                </select>
                @error('medicine_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1">Supplier</label>
                <select name="supplier_id" class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="">-- Piliin --</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}"
                            {{ old('supplier_id', $stockIn->supplier_id) == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
                @error('supplier_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1">Quantity</label>
                <input type="number" name="quantity" value="{{ old('quantity', $stockIn->quantity) }}" min="1"
                       class="w-full border border-gray-300 rounded px-3 py-2">
                @error('quantity') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1">Date Received</label>
                <input type="date" name="date_received"
                       value="{{ old('date_received', $stockIn->date_received->format('Y-m-d')) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
                @error('date_received') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
            <a href="{{ route('stock-ins.index') }}" class="ml-2 text-gray-600">Cancel</a>
        </form>
    </div>
</x-app-layout>