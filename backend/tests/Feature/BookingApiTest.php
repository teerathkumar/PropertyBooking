<?php

namespace Tests\Feature;

use App\Jobs\SendBookingConfirmationEmail;
use App\Models\Booking;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookingApiTest extends TestCase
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
        
        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);
    }

    /** @test */
    public function guest_cannot_create_booking_without_authentication()
    {
        $response = $this->postJson('/api/bookings', [
            'property_id' => $this->property->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
        ]);

        $response->assertStatus(401);
    }

    /** @test */
    public function authenticated_user_can_create_booking()
    {
        Queue::fake();
        Sanctum::actingAs($this->user);

        $response = $this->postJson('/api/bookings', [
            'property_id' => $this->property->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
        ]);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'id',
            'property_id',
            'user_id',
            'start_date',
            'end_date',
            'status',
            'total_nights',
            'total_price',
        ]);

        // Check if email job was dispatched
        Queue::assertPushed(SendBookingConfirmationEmail::class);
    }

    /** @test */
    public function booking_creation_validates_required_fields()
    {
        Sanctum::actingAs($this->user);

        $response = $this->postJson('/api/bookings', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['property_id', 'start_date', 'end_date']);
    }

    /** @test */
    public function booking_creation_validates_property_exists()
    {
        Sanctum::actingAs($this->user);

        $response = $this->postJson('/api/bookings', [
            'property_id' => 999, // Non-existent property
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['property_id']);
    }

    /** @test */
    public function booking_creation_validates_start_date_is_future()
    {
        Sanctum::actingAs($this->user);

        $response = $this->postJson('/api/bookings', [
            'property_id' => $this->property->id,
            'start_date' => now()->subDays(5)->toDateString(), // Past date
            'end_date' => now()->addDays(5)->toDateString(),
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['start_date']);
    }

    /** @test */
    public function booking_creation_validates_end_date_after_start_date()
    {
        Sanctum::actingAs($this->user);

        $response = $this->postJson('/api/bookings', [
            'property_id' => $this->property->id,
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(), // End before start
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['end_date']);
    }

    /** @test */
    public function authenticated_user_can_view_their_bookings()
    {
        Sanctum::actingAs($this->user);

        // Create some bookings for the user
        Booking::factory()->count(5)->create([
            'user_id' => $this->user->id,
            'property_id' => $this->property->id,
        ]);

        $response = $this->getJson('/api/bookings/user');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'current_page',
            'data',
            'total',
            'per_page',
        ]);
        $this->assertEquals(5, $response->json('total'));
    }

    /** @test */
    public function admin_can_view_all_bookings()
    {
        Sanctum::actingAs($this->admin);

        // Create some bookings
        Booking::factory()->count(10)->create([
            'property_id' => $this->property->id,
        ]);

        $response = $this->getJson('/api/bookings');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'current_page',
            'data',
            'total',
            'per_page',
        ]);
        $this->assertEquals(10, $response->json('total'));
    }

    /** @test */
    public function non_admin_cannot_view_all_bookings()
    {
        Sanctum::actingAs($this->user);

        $response = $this->getJson('/api/bookings');

        $response->assertStatus(403);
    }

    /** @test */
    public function admin_can_update_booking_status()
    {
        Sanctum::actingAs($this->admin);

        $booking = Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'status' => 'pending',
        ]);

        $response = $this->putJson("/api/bookings/{$booking->id}/status", [
            'status' => 'confirmed',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'confirmed']);
    }

    /** @test */
    public function non_admin_cannot_update_booking_status()
    {
        Sanctum::actingAs($this->user);

        $booking = Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
        ]);

        $response = $this->putJson("/api/bookings/{$booking->id}/status", [
            'status' => 'confirmed',
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function status_update_validates_valid_status()
    {
        Sanctum::actingAs($this->admin);

        $booking = Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
        ]);

        $response = $this->putJson("/api/bookings/{$booking->id}/status", [
            'status' => 'invalid_status',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['status']);
    }

    /** @test */
    public function status_update_requires_status_field()
    {
        Sanctum::actingAs($this->admin);

        $booking = Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
        ]);

        $response = $this->putJson("/api/bookings/{$booking->id}/status", []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['status']);
    }

    /** @test */
    public function cannot_create_booking_for_unavailable_dates()
    {
        Sanctum::actingAs($this->user);

        // Create a conflicting confirmed booking
        Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
            'status' => 'confirmed',
        ]);

        $response = $this->postJson('/api/bookings', [
            'property_id' => $this->property->id,
            'start_date' => now()->addDays(6)->toDateString(),
            'end_date' => now()->addDays(8)->toDateString(),
        ]);

        $response->assertStatus(422);
        $response->assertJson(['error' => 'Property is not available for the selected dates.']);
    }

    /** @test */
    public function booking_creation_calculates_total_nights_and_price()
    {
        Queue::fake();
        Sanctum::actingAs($this->user);

        $response = $this->postJson('/api/bookings', [
            'property_id' => $this->property->id,
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
        ]);

        $response->assertStatus(201);
        
        $booking = $response->json();
        $this->assertEquals(5, $booking['total_nights']);
        $this->assertEquals(500.00, $booking['total_price']); // 5 nights * $100
    }
}
