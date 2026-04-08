<?php

namespace Database\Factories;

use App\Models\Coupon;
use App\Models\Offer;
use App\Models\Purchase;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Coupon>
 */
class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition(): array
    {
        return [
            'offer_id' => Offer::factory(),
            'purchase_id' => Purchase::factory(),
            'code' => strtoupper(fake()->unique()->lexify('??????')) . fake()->unique()->numerify('#######'),
            'status' => 'available',
            'expiration_date' => now()->addMonths(2),
        ];
    }

    /**
     * Cupon ya canjeado.
     */
    public function redeemed(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'redeemed',
        ]);
    }

    /**
     * Cupon expirado.
     */
    public function expired(): static
    {
        return $this->state(fn(array $attributes) => [
            'expiration_date' => now()->subDay(),
        ]);
    }
}
