<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $supplier = Supplier::firstOrCreate(
            ['name' => 'MediSupply Corp.'],
            ['contact_number' => '09123456789', 'address' => 'Iligan City']
        );

        $medicines = [
            ['Paracetamol 500mg',  'Pain Reliever', 5.00,   100, now()->addMonths(18)],
            ['Amoxicillin 500mg',  'Antibiotic',    12.00,  60,  now()->addMonths(12)],
            ['Vitamin C 1000mg',   'Vitamins',      8.50,   8,   now()->addMonths(10)],
            ['Ibuprofen 400mg',    'Pain Reliever', 7.00,   45,  now()->addDays(20)],
            ['Cetirizine 10mg',    'Antihistamine', 6.00,   0,   now()->addMonths(14)],
            ['Loperamide 2mg',     'Anti-diarrheal', 9.00,  30,  now()->subDays(5)],
            ['Salbutamol 2mg',     'Respiratory',   4.50,   75,  now()->addMonths(8)],
        ];

        foreach ($medicines as [$name, $category, $price, $stock, $expiry]) {
            Medicine::create([
                'name' => $name,
                'category' => $category,
                'price' => $price,
                'stock' => $stock,
                'expiry_date' => $expiry,
                'supplier_id' => $supplier->id,
            ]);
        }
    }
}