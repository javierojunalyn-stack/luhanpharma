<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\StockIn;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with(['medicine', 'supplier'])
            ->latest('date_received')
            ->latest('id')
            ->paginate(10);

        return view('stock-ins.index', compact('stockIns'));
    }

    public function create()
    {
        return view('stock-ins.create', [
            'medicines' => Medicine::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            StockIn::create($data);
            Medicine::whereKey($data['medicine_id'])->increment('stock', $data['quantity']);
        });

        return redirect()->route('stock-ins.index')
            ->with('success', 'Nai-record na ang delivery at nadagdagan ang stock!');
    }

    public function edit(StockIn $stockIn)
    {
        return view('stock-ins.edit', [
            'stockIn' => $stockIn,
            'medicines' => Medicine::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, StockIn $stockIn)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data, $stockIn) {
            // Ibalik muna ang lumang quantity, tapos idagdag ang bago
            Medicine::whereKey($stockIn->medicine_id)->decrement('stock', $stockIn->quantity);
            $stockIn->update($data);
            Medicine::whereKey($data['medicine_id'])->increment('stock', $data['quantity']);

            // Kapag may negatibong stock, i-cancel ang lahat
            if (Medicine::where('stock', '<', 0)->exists()) {
                throw ValidationException::withMessages([
                    'quantity' => 'Hindi pwede, dahil magiging negatibo ang stock ng gamot (may naibenta na).',
                ]);
            }
        });

        return redirect()->route('stock-ins.index')
            ->with('success', 'Na-update na ang record at naitama ang stock!');
    }

    public function destroy(StockIn $stockIn)
    {
        $medicine = $stockIn->medicine;

        if ($medicine->stock < $stockIn->quantity) {
            return back()->with('error', 'Hindi mabubura: hindi sapat ang stock para ibalik ang record na ito.');
        }

        DB::transaction(function () use ($stockIn) {
            Medicine::whereKey($stockIn->medicine_id)->decrement('stock', $stockIn->quantity);
            $stockIn->delete();
        });

        return redirect()->route('stock-ins.index')
            ->with('success', 'Nabura na ang record at naibalik ang stock!');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'medicine_id' => 'required|exists:medicines,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
            'date_received' => 'required|date',
        ]);
    }
}