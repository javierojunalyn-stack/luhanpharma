<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Supplier</h2>
    </x-slot>

    <div class="py-8 max-w-xl mx-auto px-4">
        <form method="POST" action="{{ route('suppliers.update', $supplier) }}"
              class="bg-white p-6 shadow rounded space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $supplier->name) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
                @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1">Contact Number</label>
                <input type="text" name="contact_number"
                       value="{{ old('contact_number', $supplier->contact_number) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
            </div>

            <div>
                <label class="block mb-1">Address</label>
                <input type="text" name="address"
                       value="{{ old('address', $supplier->address) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2">
            </div>

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Update</button>
            <a href="{{ route('suppliers.index') }}" class="ml-2 text-gray-600">Cancel</a>
        </form>
    </div>
</x-app-layout>