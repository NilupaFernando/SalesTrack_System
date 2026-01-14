<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ShopFactory extends Factory
{
    protected $model = \App\Models\Shop::class;

    public function definition()
    {
        return [
            'name' => $this->faker->company,
            'address' => $this->faker->address,
            'phone' => $this->faker->phoneNumber,
            'notification_method' => $this->faker->randomElement(['sms', 'whatsapp', 'email']),
            'notification_value' => $this->faker->email,
        ];
    }
}
