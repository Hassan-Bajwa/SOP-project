<?php

namespace Database\Factories;
use App\Models\Supplier;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PurchaseOrder>
 */
class PurchaseOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         $status = $this->faker->randomElement(['W','P','A','R']);
        return [
            'supplier_id'=> Supplier::factory(),
         'order_number' => strtoupper($this->faker->bothify('ORD-#####')), // e.g., "ORD-12345"
         'status'=> $status,
         'total_amount'=> $this->faker->numberBetween(100, 20000),

        ];
    }
}
