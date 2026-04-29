<?php

namespace Database\Factories;

use App\Models\Language;
use App\Models\Translation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Translation>
 */
class TranslationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'language_id' => fake()->randomElement([1, 2, 3]),
    
            'key' => 'key_' . fake()->uuid(),
    
            'content' => fake()->sentence(rand(3, 8)),
        ];
    }
}
