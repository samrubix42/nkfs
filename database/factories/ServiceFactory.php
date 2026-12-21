<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(3, true));

        return [
            'type' => 'core',
            'title' => $title,
            'slug' => Str::slug($title),
            'icon' => 'lucide-wallet',
            'excerpt' => fake()->sentence(),
            'content' => '<p>'.fake()->paragraph().'</p>',
            'meta_title' => $title,
            'meta_description' => fake()->sentence(),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    /**
     * Indicate that the service is a consultancy service.
     */
    public function consultancy(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'consultancy',
        ]);
    }

    /**
     * Indicate that the service is hidden from the website.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
