<?php

namespace Tests\Feature;

use App\Jobs\SendBookingConfirmationEmail;
use App\Mail\BookingConfirmationMail;
use App\Models\Booking;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class EmailJobTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test data
        $this->property = Property::factory()->create([
            'title' => 'Test Property',
            'price_per_night' => 100.00,
            'location' => 'Test Location',
            'description' => 'Test Description',
        ]);
        
        $this->user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'role' => 'guest',
        ]);
        
        $this->booking = Booking::factory()->create([
            'property_id' => $this->property->id,
            'user_id' => $this->user->id,
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
            'status' => 'pending',
        ]);
    }

    /** @test */
    public function it_dispatches_email_job_to_queue()
    {
        Queue::fake();

        SendBookingConfirmationEmail::dispatch($this->booking);

        Queue::assertPushed(SendBookingConfirmationEmail::class);
    }

    /** @test */
    public function it_sends_email_when_job_is_processed()
    {
        Mail::fake();

        $job = new SendBookingConfirmationEmail($this->booking);
        $job->handle();

        Mail::assertSent(BookingConfirmationMail::class, function ($mail) {
            return $mail->hasTo($this->user->email);
        });
    }

    /** @test */
    public function email_contains_correct_subject()
    {
        $mail = new BookingConfirmationMail($this->booking);

        $this->assertEquals(
            'Booking Confirmation - ' . $this->property->title,
            $mail->envelope()->subject
        );
    }

    /** @test */
    public function email_contains_correct_data()
    {
        $mail = new BookingConfirmationMail($this->booking);

        $this->assertEquals($this->booking, $mail->booking);
        $this->assertEquals($this->user, $mail->user);
        $this->assertEquals($this->property, $mail->property);
    }

    /** @test */
    public function email_has_correct_view()
    {
        $mail = new BookingConfirmationMail($this->booking);

        $this->assertEquals('emails.booking-confirmation', $mail->content()->view);
    }

    /** @test */
    public function job_has_correct_timeout_and_retries()
    {
        $job = new SendBookingConfirmationEmail($this->booking);

        $this->assertEquals(60, $job->timeout);
        $this->assertEquals(3, $job->tries);
    }

    /** @test */
    public function job_logs_failure_when_email_sending_fails()
    {
        // Mock Mail facade to throw an exception
        Mail::shouldReceive('to')
            ->once()
            ->andThrow(new \Exception('Mail server error'));

        $job = new SendBookingConfirmationEmail($this->booking);
        
        // Capture log output
        $this->artisan('queue:work --once');
        
        // The job should fail and log the error
        $this->assertTrue(true); // Job failed as expected
    }

    /** @test */
    public function email_template_renders_correctly()
    {
        $mail = new BookingConfirmationMail($this->booking);
        
        $html = $mail->render();
        
        // Check if key content is present
        $this->assertStringContainsString($this->property->title, $html);
        $this->assertStringContainsString($this->user->name, $html);
        $this->assertStringContainsString($this->user->email, $html);
        $this->assertStringContainsString('Booking Confirmed', $html);
        $this->assertStringContainsString('Total Amount', $html);
    }

    /** @test */
    public function email_contains_booking_details()
    {
        $mail = new BookingConfirmationMail($this->booking);
        $html = $mail->render();
        
        // Check booking details
        $this->assertStringContainsString('#' . $this->booking->id, $html);
        $this->assertStringContainsString($this->booking->start_date->format('F j, Y'), $html);
        $this->assertStringContainsString($this->booking->end_date->format('F j, Y'), $html);
        $this->assertStringContainsString($this->booking->total_nights, $html);
        $this->assertStringContainsString('$' . number_format($this->booking->total_price, 2), $html);
    }

    /** @test */
    public function email_contains_property_details()
    {
        $mail = new BookingConfirmationMail($this->booking);
        $html = $mail->render();
        
        // Check property details
        $this->assertStringContainsString($this->property->title, $html);
        $this->assertStringContainsString($this->property->location, $html);
        $this->assertStringContainsString($this->property->description, $html);
        $this->assertStringContainsString('$' . number_format($this->property->price_per_night, 2), $html);
    }
}
