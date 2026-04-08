<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'cliente',
        ];
    }

    /**
     * Estado para crear un usuario administrador.
     */
    public function admin(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'Admin ' . fake()->firstName(),
            'role' => 'admin',
        ]);
    }

    /**
     * Estado para crear un usuario empresa.
     */
    public function empresa(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'Empresa ' . fake()->company(),
            'role' => 'empresa',
        ]);
    }

    /**
     * Estado para crear un usuario cliente.
     */
    public function cliente(): static
    {
        return $this->state(fn(array $attributes) => [
            'role' => 'cliente',
        ]);
    }
}
