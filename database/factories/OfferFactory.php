<?php

namespace Database\Factories;

use App\Models\Offer;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Offer>
 */
class OfferFactory extends Factory
{
    protected $model = Offer::class;

    public function definition(): array
    {
        $regularPrice = fake()->randomFloat(2, 15, 100);

        return [
            'company_id' => Company::factory(),
            'title' => fake()->sentence(3),
            'regular_price' => $regularPrice,
            'offer_price' => round($regularPrice * 0.5, 2),
            'start_date' => now()->subDay(),
            'end_date' => now()->addMonth(),
            'limit_date' => now()->addMonths(2),
            'coupon_limit' => fake()->optional(0.7)->numberBetween(10, 100),
            'description' => fake()->paragraph(),
            'details' => fake()->sentence(),
            'status' => 'approved',
        ];
    }

    /**
     * Oferta pendiente de aprobacion.
     */
    public function pending(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'pending',
        ]);
    }

    /**
     * Oferta rechazada.
     */
    public function rejected(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'rejected',
        ]);
    }

    /**
     * Oferta expirada (fuera de fechas).
     */
    public function expired(): static
    {
        return $this->state(fn(array $attributes) => [
            'start_date' => now()->subMonths(3),
            'end_date' => now()->subMonth(),
            'limit_date' => now()->subWeek(),
            'status' => 'approved',
        ]);
    }

    /**
     * Oferta que aun no inicia.
     */
    public function future(): static
    {
        return $this->state(fn(array $attributes) => [
            'start_date' => now()->addMonth(),
            'end_date' => now()->addMonths(2),
            'limit_date' => now()->addMonths(3),
            'status' => 'approved',
        ]);
    }
}
