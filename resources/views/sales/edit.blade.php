<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Sale #{{ $sale->id }}</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4">
        <form method="POST" action="{{ route('sales.update', $sale) }}"
              class="bg-white p-6 shadow rounded space-y-4">
            @csrf
            @method('PUT')
            @include('sales._form')

            <button class="px-4 py-2 bg-blue-600 text-white rounded">Update Sale</button>
            <a href="{{ route('sales.index') }}" class="ml-2 text-gray-600">Cancel</a>
        </form>
    </div>
</x-app-layout>