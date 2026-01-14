<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Shop;

class InvoiceFactory extends Factory
{
    protected $model = \App\Models\Invoice::class;

    public function definition()
    {
        $subtotal = $this->faker->numberBetween(1000, 10000);
        $advance = $this->faker->numberBetween(0, $subtotal);
        $status = $advance == 0 ? 'pending' : ($advance < $subtotal ? 'partial' : 'completed');

        return [
            'user_id' => User::inRandomOrder()->first()?->id ?? 1,
            'shop_id' => Shop::inRandomOrder()->first()?->id ?? 1,
            'invoice_number' => $this->faker->unique()->numerify('INV-####'),
            'subtotal' => $subtotal,
            'total_price' => $subtotal,
            'advance' => $advance,
            'status' => $status,
            'created_at' => $this->faker->dateTimeThisYear(),
            'updated_at' => now(),
        ];
    }
}
