<?php

namespace App\Services;

use App\Jobs\SendBookingConfirmationEmail;
use App\Models\Booking;
use App\Models\Property;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class BookingService
{
    /**
     * Create a new booking
     */
    public function createBooking(array $data, User $user): Booking
    {
        // Validate booking dates
        $this->validateBookingDates($data['property_id'], $data['start_date'], $data['end_date']);

        // Create the booking
        $booking = Booking::create([
            'property_id' => $data['property_id'],
            'user_id' => $user->id,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'status' => 'pending',
        ]);

        // Dispatch email job for booking confirmation
        SendBookingConfirmationEmail::dispatch($booking);

        return $booking;
    }

    /**
     * Get all bookings (admin only)
     */
    public function getAllBookings(): LengthAwarePaginator
    {
        return Booking::with(['property', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
    }

    /**
     * Get user's bookings
     */
    public function getUserBookings(User $user): LengthAwarePaginator
    {
        return $user->bookings()
            ->with('property')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    /**
     * Update booking status
     */
    public function updateBookingStatus(int $bookingId, string $status): Booking
    {
        $booking = Booking::findOrFail($bookingId);
        $booking->update(['status' => $status]);
        return $booking;
    }

    /**
     * Validate booking dates
     */
    private function validateBookingDates(int $propertyId, string $startDate, string $endDate): void
    {
        $property = Property::findOrFail($propertyId);
        
        // Check if property is available for these dates
        if (!$property->isAvailableForDates($startDate, $endDate)) {
            throw new \InvalidArgumentException('Property is not available for the selected dates.');
        }

        // Check if start date is before end date
        if ($startDate >= $endDate) {
            throw new \InvalidArgumentException('Start date must be before end date.');
        }

        // Check if dates are in the future
        if ($startDate <= now()->toDateString()) {
            throw new \InvalidArgumentException('Start date must be in the future.');
        }
    }
}

