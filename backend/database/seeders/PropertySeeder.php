<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $properties = [
            [
                'title' => 'Cozy Mountain Cabin',
                'description' => 'Beautiful wooden cabin with stunning mountain views. Perfect for a peaceful getaway.',
                'price_per_night' => 150.00,
                'location' => 'Aspen, Colorado',
                'amenities' => ['WiFi', 'Kitchen', 'Fireplace', 'Mountain View', 'Parking'],
                'images' => [
                    'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?w=800',
                    'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=800'
                ],
            ],
            [
                'title' => 'Beachfront Villa',
                'description' => 'Luxurious villa steps from the beach with private pool and ocean views.',
                'price_per_night' => 300.00,
                'location' => 'Maui, Hawaii',
                'amenities' => ['Private Pool', 'Beach Access', 'Ocean View', 'Full Kitchen', 'Air Conditioning'],
                'images' => [
                    'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800',
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800'
                ],
            ],
            [
                'title' => 'Downtown Loft',
                'description' => 'Modern loft in the heart of the city with rooftop access and city skyline views.',
                'price_per_night' => 200.00,
                'location' => 'New York, NY',
                'amenities' => ['Rooftop Access', 'City View', 'Modern Appliances', 'Gym Access', 'Doorman'],
                'images' => [
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800',
                    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800'
                ],
            ],
            [
                'title' => 'Desert Oasis',
                'description' => 'Unique desert retreat with panoramic views and stargazing opportunities.',
                'price_per_night' => 180.00,
                'location' => 'Sedona, Arizona',
                'amenities' => ['Stargazing Deck', 'Desert View', 'Outdoor Shower', 'BBQ Grill', 'Hiking Trails'],
                'images' => [
                    'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800',
                    'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=800'
                ],
            ],
        ];

        foreach ($properties as $propertyData) {
            Property::create($propertyData);
        }
    }
}

