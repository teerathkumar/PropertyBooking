<?php

namespace Tests\Feature;

use App\Jobs\SendBookingConfirmationEmail;
use App\Models\Booking;
use App\Models\Property;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class BookingServiceTest extends TestCase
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
        
        $this->bookingService = app(BookingService::class);
    }

    /** @test */
    public function it_creates_a_booking_successfully()
    {
        $bookingData = [
            'property_id' => $this->property->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
        ];

        $booking = $this->bookingService->createBooking($bookingData, $this->user);

        $this->assertInstanceOf(Booking::class, $booking);
        $this->assertEquals($this->property->id, $booking->property_id);
        $this->assertEquals($this->user->id, $booking->user_id);
        $this->assertEquals($bookingData['start_date'], $booking->start_date->toDateString());
        $this->assertEquals($bookingData['end_date'], $booking->end_date->toDateString());
        $this->assertEquals('pending', $booking->status);
    }

    /** @test */
    public function it_dispatches_email_job_when_booking_is_created()
    {
        Queue::fake();

        $bookingData = [
            'property_id' => $this->property->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
        ];

        $this->bookingService->createBooking($bookingData, $this->user);

        Queue::assertPushed(SendBookingConfirmationEmail::class);
    }

    /** @test */
    public function it_throws_exception_for_invalid_dates()
    {
        $this->expectException(\InvalidArgumentException::class);

        $bookingData = [
            'property_id' => $this->property->id,
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(), // End date before start date
        ];

        $this->bookingService->createBooking($bookingData, $this->user);
    }

    /** @test */
    public function it_throws_exception_for_past_dates()
    {
        $this->expectException(\InvalidArgumentException::class);

        $bookingData = [
            'property_id' => $this->property->id,
            'start_date' => now()->subDays(5)->toDateString(), // Past date
            'end_date' => now()->addDays(5)->toDateString(),
        ];

        $this->bookingService->createBooking($bookingData, $this->user);
    }

    /** @test */
    public function it_throws_exception_when_property_is_not_available()
    {
        // Create a conflicting confirmed booking
        Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
            'status' => 'confirmed',
        ]);

        $this->expectException(\InvalidArgumentException::class);

        $bookingData = [
            'property_id' => $this->property->id,
            'start_date' => now()->addDays(6)->toDateString(),
            'end_date' => now()->addDays(8)->toDateString(),
        ];

        $this->bookingService->createBooking($bookingData, $this->user);
    }

    /** @test */
    public function it_calculates_total_nights_correctly()
    {
        $bookingData = [
            'property_id' => $this->property->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
        ];

        $booking = $this->bookingService->createBooking($bookingData, $this->user);

        $this->assertEquals(5, $booking->total_nights);
    }

    /** @test */
    public function it_calculates_total_price_correctly()
    {
        $bookingData = [
            'property_id' => $this->property->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
        ];

        $booking = $this->bookingService->createBooking($bookingData, $this->user);

        $expectedPrice = 100.00 * 5; // 5 nights * $100 per night
        $this->assertEquals($expectedPrice, $booking->total_price);
    }

    /** @test */
    public function it_gets_all_bookings_with_pagination()
    {
        // Create multiple bookings
        Booking::factory()->count(25)->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
        ]);

        $bookings = $this->bookingService->getAllBookings();

        $this->assertInstanceOf(\Illuminate\Pagination\LengthAwarePaginator::class, $bookings);
        $this->assertEquals(25, $bookings->total());
        $this->assertEquals(20, $bookings->perPage());
    }

    /** @test */
    public function it_gets_user_bookings_with_pagination()
    {
        // Create multiple bookings for the user
        Booking::factory()->count(15)->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
        ]);

        $bookings = $this->bookingService->getUserBookings($this->user);

        $this->assertInstanceOf(\Illuminate\Pagination\LengthAwarePaginator::class, $bookings);
        $this->assertEquals(15, $bookings->total());
        $this->assertEquals(10, $bookings->perPage());
    }

    /** @test */
    public function it_updates_booking_status_successfully()
    {
        $booking = Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'status' => 'pending',
        ]);

        $updatedBooking = $this->bookingService->updateBookingStatus($booking->id, 'confirmed');

        $this->assertEquals('confirmed', $updatedBooking->status);
        $this->assertEquals($booking->id, $updatedBooking->id);
    }

    /** @test */
    public function it_throws_exception_for_invalid_status()
    {
        $booking = Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
        ]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $this->bookingService->updateBookingStatus($booking->id, 'invalid_status');
    }

    /** @test */
    public function it_throws_exception_for_nonexistent_booking()
    {
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        $this->bookingService->updateBookingStatus(999, 'confirmed');
    }
}
