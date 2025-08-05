<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OrderItem;
use App\Models\PurchaseOrder;
use Illuminate\Support\Str;


class OrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $orders = PurchaseOrder::all();

        foreach ($orders as $order) {
            for ($i = 1; $i <= rand(2, 5); $i++) {
                OrderItem::create([
                    'purchase_order_id' => $order->id,
                    'sku' => 'SKU-' . strtoupper(Str::random(5)),
                    'description' => 'Item for order ' . $order->order_no,
                    'qty' => rand(1, 10),
                    'unit_price' => rand(1000, 5000) / 100,
                ]);
            }
        }
    }
}
