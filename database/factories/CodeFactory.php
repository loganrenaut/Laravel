<?php

namespace Database\Factories;

use App\Models\code;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<code>
 */
class CodeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentences(3);

        return [
            'title' => $title,
            'description' => fake()->paragraph(),
            'url' => 'https://'.Str::slug($title).'example.com',
            'status' => fake()->randomElement(['en_cours', 'termine']),
        ];
    }
}
