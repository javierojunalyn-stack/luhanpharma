<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockIn;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'admin')->first() ?? User::first();

        if (! $user) {
            $this->command->error('Walang user. Mag-seed o gumawa muna ng user.');
            return;
        }

        // [gamot, quantity, ilang araw na ang nakalipas]
        $stockIns = [
            ['Paracetamol 500mg', 200, 45],
            ['Amoxicillin 500mg', 100, 40],
            ['Ibuprofen 400mg',    80, 30],
            ['Salbutamol 2mg',     60, 21],
            ['Paracetamol 500mg', 150, 10],
            ['Amoxicillin 500mg',  50, 3],
        ];

        foreach ($stockIns as [$name, $qty, $daysAgo]) {
            $medicine = Medicine::where('name', $name)->first();

            if (! $medicine) {
                $this->command->warn("Walang gamot na '{$name}'. Nilaktawan.");
                continue;
            }

            $date = now()->subDays($daysAgo);

            $stockIn = new StockIn([
                'medicine_id' => $medicine->id,
                'supplier_id' => $medicine->supplier_id,
                'quantity' => $qty,
                'date_received' => $date->toDateString(),
            ]);
            $stockIn->created_at = $date;
            $stockIn->updated_at = $date;
            $stockIn->save();

            $medicine->increment('stock', $qty);
        }

        // [ilang araw na ang nakalipas, payment, [gamot => quantity]]
        $sales = [
            [55, 'cash',  ['Paracetamol 500mg' => 12, 'Amoxicillin 500mg' => 6]],
            [48, 'gcash', ['Ibuprofen 400mg' => 8]],
            [40, 'cash',  ['Salbutamol 2mg' => 10, 'Paracetamol 500mg' => 20]],
            [33, 'card',  ['Amoxicillin 500mg' => 10, 'Ibuprofen 400mg' => 5]],
            [28, 'cash',  ['Paracetamol 500mg' => 15]],
            [24, 'gcash', ['Salbutamol 2mg' => 6, 'Amoxicillin 500mg' => 8]],
            [20, 'cash',  ['Ibuprofen 400mg' => 10, 'Paracetamol 500mg' => 10]],
            [16, 'cash',  ['Amoxicillin 500mg' => 12]],
            [12, 'card',  ['Paracetamol 500mg' => 25, 'Salbutamol 2mg' => 8]],
            [9,  'cash',  ['Ibuprofen 400mg' => 6]],
            [6,  'gcash', ['Paracetamol 500mg' => 18, 'Amoxicillin 500mg' => 7]],
            [4,  'cash',  ['Salbutamol 2mg' => 5, 'Ibuprofen 400mg' => 4]],
            [2,  'cash',  ['Paracetamol 500mg' => 10, 'Amoxicillin 500mg' => 9]],
            [1,  'gcash', ['Ibuprofen 400mg' => 7, 'Salbutamol 2mg' => 6]],
            [0,  'cash',  ['Paracetamol 500mg' => 14, 'Amoxicillin 500mg' => 5]],
        ];

        foreach ($sales as [$daysAgo, $payment, $items]) {
            $lines = [];
            $total = 0;

            foreach ($items as $name => $qty) {
                $medicine = Medicine::where('name', $name)->first();

                if (! $medicine || $medicine->stock < $qty || $medicine->expiry_date->isPast()) {
                    continue;
                }

                $lines[] = [$medicine, $qty];
                $total += $medicine->price * $qty;
            }

            if (empty($lines)) {
                continue;
            }

            $date = now()->subDays($daysAgo)->setTime(9 + ($daysAgo % 8), 30);

            $sale = new Sale([
                'user_id' => $user->id,
                'payment_method' => $payment,
                'total' => $total,
            ]);
            $sale->created_at = $date;
            $sale->updated_at = $date;
            $sale->save();

            foreach ($lines as [$medicine, $qty]) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'medicine_id' => $medicine->id,
                    'quantity' => $qty,
                    'price' => $medicine->price,
                    'subtotal' => $medicine->price * $qty,
                ]);

                $medicine->decrement('stock', $qty);
            }
        }

        $this->command->info('Naidagdag na ang sample na Stock-In at Sales.');
    }
}