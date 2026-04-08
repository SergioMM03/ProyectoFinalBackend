<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Company>
 */
class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'code' => strtoupper(fake()->unique()->lexify('???')) . fake()->unique()->numerify('###'),
            'address' => fake()->address(),
            'contact_name' => fake()->name(),
            'phone' => fake()->numerify('7###-####'),
            'email' => fake()->unique()->companyEmail(),
            'commission_percentage' => fake()->randomFloat(2, 5, 20),
            'category_id' => Category::factory(),
            'user_id' => User::factory()->empresa(),
        ];
    }
}
