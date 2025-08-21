<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\Availability;
use Illuminate\Database\Seeder;

class AvailabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $properties = Property::all();

        foreach ($properties as $property) {
            // Create availability for next 6 months
            $startDate = now()->addDays(7);
            
            for ($i = 0; $i < 6; $i++) {
                $periodStart = $startDate->copy()->addMonths($i);
                $periodEnd = $periodStart->copy()->addDays(rand(5, 15));
                
                Availability::create([
                    'property_id' => $property->id,
                    'start_date' => $periodStart->format('Y-m-d'),
                    'end_date' => $periodEnd->format('Y-m-d'),
                ]);
            }
        }
    }
}

