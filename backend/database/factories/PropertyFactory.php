<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $locations = ['Miami Beach', 'New York', 'Los Angeles', 'Chicago', 'Seattle', 'Austin', 'Denver', 'Nashville'];
        $amenities = ['WiFi', 'Pool', 'Kitchen', 'Parking', 'Air Conditioning', 'Balcony', 'Garden', 'BBQ'];
        
        return [
            'title' => fake()->words(3, true) . ' ' . fake()->randomElement(['House', 'Apartment', 'Villa', 'Condo', 'Cottage']),
            'description' => fake()->paragraph(3),
            'price_per_night' => fake()->randomFloat(2, 50, 500),
            'location' => fake()->randomElement($locations),
            'amenities' => fake()->randomElements($amenities, fake()->numberBetween(3, 6)),
            'images' => [
                'https://via.placeholder.com/800x600?text=Property+Image+1',
                'https://via.placeholder.com/800x600?text=Property+Image+2',
                'https://via.placeholder.com/800x600?text=Property+Image+3',
            ],
        ];
    }
}
