<?php

namespace Tests\Feature;

use App\Models\Availability;
use App\Models\Booking;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test data
        $this->property = Property::factory()->create([
            'title' => 'Test Property',
            'price_per_night' => 100.00,
        ]);
        
        $this->user = User::factory()->create([
            'role' => 'guest',
        ]);
    }

    /** @test */
    public function property_is_available_by_default_when_no_bookings_exist()
    {
        $startDate = now()->addDays(5)->toDateString();
        $endDate = now()->addDays(10)->toDateString();

        $isAvailable = $this->property->isAvailableForDates($startDate, $endDate);

        $this->assertTrue($isAvailable);
    }

    /** @test */
    public function property_is_not_available_when_confirmed_booking_conflicts()
    {
        // Create a conflicting confirmed booking
        Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
            'status' => 'confirmed',
        ]);

        $startDate = now()->addDays(6)->toDateString();
        $endDate = now()->addDays(8)->toDateString();

        $isAvailable = $this->property->isAvailableForDates($startDate, $endDate);

        $this->assertFalse($isAvailable);
    }

    /** @test */
    public function property_is_available_when_pending_booking_exists()
    {
        // Create a pending booking (should not block availability)
        Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
            'status' => 'pending',
        ]);

        $startDate = now()->addDays(6)->toDateString();
        $endDate = now()->addDays(8)->toDateString();

        $isAvailable = $this->property->isAvailableForDates($startDate, $endDate);

        $this->assertTrue($isAvailable);
    }

    /** @test */
    public function property_is_available_when_booking_dates_dont_overlap()
    {
        // Create a booking for different dates
        Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
            'status' => 'confirmed',
        ]);

        // Request dates that don't overlap
        $startDate = now()->addDays(15)->toDateString();
        $endDate = now()->addDays(20)->toDateString();

        $isAvailable = $this->property->isAvailableForDates($startDate, $endDate);

        $this->assertTrue($isAvailable);
    }

    /** @test */
    public function property_is_not_available_when_booking_partially_overlaps_start()
    {
        // Create a booking
        Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
            'status' => 'confirmed',
        ]);

        // Request dates that overlap at the start
        $startDate = now()->addDays(3)->toDateString();
        $endDate = now()->addDays(7)->toDateString();

        $isAvailable = $this->property->isAvailableForDates($startDate, $endDate);

        $this->assertFalse($isAvailable);
    }

    /** @test */
    public function property_is_not_available_when_booking_partially_overlaps_end()
    {
        // Create a booking
        Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
            'status' => 'confirmed',
        ]);

        // Request dates that overlap at the end
        $startDate = now()->addDays(8)->toDateString();
        $endDate = now()->addDays(15)->toDateString();

        $isAvailable = $this->property->isAvailableForDates($startDate, $endDate);

        $this->assertFalse($isAvailable);
    }

    /** @test */
    public function property_is_not_available_when_requested_dates_contain_existing_booking()
    {
        // Create a booking
        Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
            'status' => 'confirmed',
        ]);

        // Request dates that completely contain the existing booking
        $startDate = now()->addDays(3)->toDateString();
        $endDate = now()->addDays(15)->toDateString();

        $isAvailable = $this->property->isAvailableForDates($startDate, $endDate);

        $this->assertFalse($isAvailable);
    }

    /** @test */
    public function property_is_available_for_same_day_checkout_and_checkin()
    {
        // Create a booking that ends on day 5
        Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(1),
            'end_date' => now()->addDays(5),
            'status' => 'confirmed',
        ]);

        // Request dates starting on day 5 (same day checkout/checkin)
        $startDate = now()->addDays(5)->toDateString();
        $endDate = now()->addDays(10)->toDateString();

        $isAvailable = $this->property->isAvailableForDates($startDate, $endDate);

        $this->assertTrue($isAvailable);
    }

    /** @test */
    public function multiple_confirmed_bookings_block_availability()
    {
        // Create multiple overlapping bookings
        Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
            'status' => 'confirmed',
        ]);

        Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(15),
            'end_date' => now()->addDays(20),
            'status' => 'confirmed',
        ]);

        // Request dates that overlap with first booking
        $startDate = now()->addDays(6)->toDateString();
        $endDate = now()->addDays(8)->toDateString();

        $isAvailable = $this->property->isAvailableForDates($startDate, $endDate);

        $this->assertFalse($isAvailable);
    }

    /** @test */
    public function cancelled_bookings_dont_block_availability()
    {
        // Create a cancelled booking
        Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
            'status' => 'cancelled',
        ]);

        $startDate = now()->addDays(6)->toDateString();
        $endDate = now()->addDays(8)->toDateString();

        $isAvailable = $this->property->isAvailableForDates($startDate, $endDate);

        $this->assertTrue($isAvailable);
    }

    /** @test */
    public function completed_bookings_dont_block_availability()
    {
        // Create a completed booking
        Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
            'status' => 'completed',
        ]);

        $startDate = now()->addDays(6)->toDateString();
        $endDate = now()->addDays(8)->toDateString();

        $isAvailable = $this->property->isAvailableForDates($startDate, $endDate);

        $this->assertTrue($isAvailable);
    }
}
