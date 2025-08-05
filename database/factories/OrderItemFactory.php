<?php

namespace Database\Factories;
use App\Models\OrderItem;
use App\Models\PurchaseOrder;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'purchase_order_id'=>PurchaseOrder::factory(),
            'sku'=> strtoupper($this->faker->bothify('SKU-#####')),
            'description'=> $this->faker->sentence(),
            'qty'=> $this->faker->numberBetween(1, 200),
            'unit_price'=> $this->faker->randomFloat(2, 10, 1000),
        ];
    }
}
