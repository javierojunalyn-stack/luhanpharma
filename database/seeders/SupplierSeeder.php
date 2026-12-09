<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['MediSupply Corp.',      '09123456789', 'Iligan City'],
            ['HealthPlus Distributors', '09234567890', 'Cagayan de Oro City'],
            ['Mindanao Pharma Trading', '09345678901', 'Davao City'],
            ['CareFirst Wholesale',   '09456789012', 'Marawi City'],
        ];

        foreach ($suppliers as [$name, $contact, $address]) {
            Supplier::firstOrCreate(
                ['name' => $name],
                ['contact_number' => $contact, 'address' => $address]
            );
        }
    }
}