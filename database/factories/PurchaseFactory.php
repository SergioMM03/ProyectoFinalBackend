<?php

namespace Database\Factories;

use App\Models\Purchase;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Purchase>
 */
class PurchaseFactory extends Factory
{
    protected $model = Purchase::class;

    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'total_amount' => fake()->randomFloat(2, 5, 200),
        ];
    }
}
