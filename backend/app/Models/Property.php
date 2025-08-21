<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'price_per_night',
        'location',
        'amenities',
        'images',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_per_night' => 'decimal:2',
            'amenities' => 'array',
            'images' => 'array',
        ];
    }

    /**
     * Get all availabilities for the property
     */
    public function availabilities()
    {
        return $this->hasMany(Availability::class);
    }

    /**
     * Get all bookings for the property
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Check if property is available for given dates
     */
    public function isAvailableForDates($startDate, $endDate): bool
    {
        // Properties are available by default unless there are specific conflicts
        
        // Check if there are any conflicting confirmed bookings
        $hasConflict = $this->bookings()
            ->where('status', 'confirmed')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('start_date', '<', $startDate)
                            ->where('end_date', '>', $startDate);
                    })
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('start_date', '<', $endDate)
                            ->where('end_date', '>', $endDate);
                    });
            })
            ->exists();

        if ($hasConflict) {
            return false;
        }

        // For now, assume properties are available year-round
        // In the future, you can add specific availability restrictions here
        return true;
    }
}

