<?php

namespace Database\Factories;
Use App\Models\Supplier;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Supplier>
 */
class SupplierFactory extends Factory
{

     protected $model = Supplier::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'=> $this->faker->name(),
            'email'=> $this->faker->email(),
            'region'=> $this->faker->state(),
            'vat_number'=> strtoupper($this->faker->bothify('??########')), // e.g., "AB12345678",
        ];
    }
}
