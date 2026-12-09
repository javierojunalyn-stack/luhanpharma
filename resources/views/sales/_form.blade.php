@php
    $rows = old('items', isset($sale)
        ? $sale->items->map(fn ($i) => ['medicine_id' => $i->medicine_id, 'quantity' => $i->quantity])->values()->all()
        : [['medicine_id' => '', 'quantity' => 1]]);
@endphp

@if ($errors->any())
    <div class="p-3 bg-red-100 text-red-800 rounded">
        <ul class="list-disc ml-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div>
    <label class="block mb-1">Payment Method</label>
    <select name="payment_method" class="w-full border border-gray-300 rounded px-3 py-2">
        @foreach (['cash' => 'Cash', 'gcash' => 'GCash', 'card' => 'Card'] as $value => $label)
            <option value="{{ $value }}"
                {{ old('payment_method', $sale->payment_method ?? 'cash') == $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <label class="block mb-2 font-semibold">Mga gamot</label>

    <div id="rows" class="space-y-2">
        @foreach ($rows as $i => $row)
            <div class="item-row flex gap-2">
                <select name="items[{{ $i }}][medicine_id]"
                        class="flex-1 border border-gray-300 rounded px-3 py-2">
                    <option value="">-- Piliin ang gamot --</option>
                    @foreach ($medicines as $m)
                        <option value="{{ $m->id }}"
                            {{ ($row['medicine_id'] ?? '') == $m->id ? 'selected' : '' }}>
                            {{ $m->name }} - ₱{{ number_format($m->price, 2) }} (Stock: {{ $m->stock }})
                        </option>
                    @endforeach
                </select>
                <input type="number" min="1" name="items[{{ $i }}][quantity]"
                       value="{{ $row['quantity'] ?? 1 }}"
                       class="w-24 border border-gray-300 rounded px-3 py-2">
                <button type="button" class="remove-row text-red-600 px-2">✕</button>
            </div>
        @endforeach
    </div>

    <button type="button" id="add-row" class="mt-3 text-blue-600">+ Add item</button>
</div>

<script>
    const rows = document.getElementById('rows');

    function reindex() {
        rows.querySelectorAll('.item-row').forEach((row, i) => {
            row.querySelectorAll('select, input').forEach(el => {
                el.name = el.name.replace(/items\[\d+\]/, 'items[' + i + ']');
            });
        });
    }

    document.getElementById('add-row').addEventListener('click', () => {
        const clone = rows.querySelector('.item-row').cloneNode(true);
        clone.querySelector('select').value = '';
        clone.querySelector('input').value = 1;
        rows.appendChild(clone);
        reindex();
    });

    rows.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-row')
            && rows.querySelectorAll('.item-row').length > 1) {
            e.target.closest('.item-row').remove();
            reindex();
        }
    });
</script>