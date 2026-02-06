<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Suscripcion>
 */
class SuscripcionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
                'Plan' => fake()->randomElement(['Básico', 'Estándar', 'Premium', 'Enterprise']),
                'CostoMensual' => fake()->randomFloat(2, 9.99, 199.99),
                'MaximoDias' => fake()->numberBetween(30, 365),
                'Vencimiento' => fake()->dateTimeBetween('now', '+1 year'),
        ];
    }
}
