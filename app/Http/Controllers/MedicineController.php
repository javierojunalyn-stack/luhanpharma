<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Supplier;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $medicines = Medicine::with('supplier')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('medicines.index', compact('medicines'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        return view('medicines.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        Medicine::create($this->validated($request));

        return redirect()->route('medicines.index')
            ->with('success', 'Naidagdag na ang gamot!');
    }

    public function edit(Medicine $medicine)
    {
        $suppliers = Supplier::orderBy('name')->get();
        return view('medicines.edit', compact('medicine', 'suppliers'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $medicine->update($this->validated($request));

        return redirect()->route('medicines.index')
            ->with('success', 'Na-update na ang gamot!');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();

        return redirect()->route('medicines.index')
            ->with('success', 'Nabura na ang gamot!');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'expiry_date' => 'required|date',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);
    }
}