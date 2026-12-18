<?php

namespace Database\Factories;

use App\Models\PartnerRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PartnerRequest>
 */
class PartnerRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '98'.fake()->numerify('########'),
            'company' => fake()->company(),
            'message' => fake()->sentence(),
        ];
    }
}
