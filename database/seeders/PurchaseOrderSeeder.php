<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;
use App\Models\PurchaseOrder;

class PurchaseOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $suppliers = Supplier::all();

        foreach ($suppliers as $supplier) {
            // Each supplier gets 3 orders with unique order_no per supplier
            for ($i = 1; $i <= 3; $i++) {
                PurchaseOrder::create([
                    'supplier_id' => $supplier->id,
                    'order_no' => 'PO-' . $supplier->id . '-' . $i,
                    'status' => collect(['W', 'P', 'A', 'R'])->random(),
                    'total_amount' => rand(5000, 15000) / 100,
                ]);
            }
        }
    }
}
