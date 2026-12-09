<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('user')->withCount('items')->latest()->paginate(10);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        return view('sales.create', [
            'medicines' => Medicine::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $sale = DB::transaction(function () use ($data) {
            $sale = Sale::create([
                'user_id' => Auth::id(),
                'payment_method' => $data['payment_method'],
                'total' => 0,
            ]);
            $this->saveItems($sale, $data['items']);
            return $sale;
        });

        return redirect()->route('sales.show', $sale)
            ->with('success', 'Na-record na ang benta!');
    }

    public function show(Sale $sale)
    {
        $sale->load(['user', 'items.medicine']);
        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $sale->load('items');
        return view('sales.edit', [
            'sale' => $sale,
            'medicines' => Medicine::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Sale $sale)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data, $sale) {
            $this->restoreStock($sale);
            $sale->update(['payment_method' => $data['payment_method']]);
            $this->saveItems($sale, $data['items']);
        });

        return redirect()->route('sales.show', $sale)
            ->with('success', 'Na-update na ang benta!');
    }

    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            $this->restoreStock($sale);
            $sale->delete();
        });

        return redirect()->route('sales.index')
            ->with('success', 'Nabura na ang benta at naibalik ang stock!');
    }

    private function restoreStock(Sale $sale): void
    {
        foreach ($sale->items as $item) {
            Medicine::whereKey($item->medicine_id)->increment('stock', $item->quantity);
        }
        $sale->items()->delete();
    }

    private function saveItems(Sale $sale, array $items): void
    {
        $total = 0;

        foreach ($items as $row) {
            $medicine = Medicine::lockForUpdate()->findOrFail($row['medicine_id']);

            if ($medicine->expiry_date->isPast()) {
                throw ValidationException::withMessages([
                    'items' => "Expired na ang {$medicine->name}, hindi pwedeng ibenta.",
                ]);
            }

            if ($medicine->stock < $row['quantity']) {
                throw ValidationException::withMessages([
                    'items' => "Kulang ang stock ng {$medicine->name} (available: {$medicine->stock}).",
                ]);
            }

            $subtotal = $medicine->price * $row['quantity'];

            SaleItem::create([
                'sale_id' => $sale->id,
                'medicine_id' => $medicine->id,
                'quantity' => $row['quantity'],
                'price' => $medicine->price,
                'subtotal' => $subtotal,
            ]);

            $medicine->decrement('stock', $row['quantity']);
            $total += $subtotal;
        }

        $sale->update(['total' => $total]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'payment_method' => 'required|in:cash,gcash,card',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|exists:medicines,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);
    }
}