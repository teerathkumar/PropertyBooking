<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'property_id',
        'start_date',
        'end_date',
        'price_per_night',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'price_per_night' => 'decimal:2',
        ];
    }

    /**
     * Get the property that owns the availability
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * Check if a date falls within this availability period
     */
    public function isDateAvailable($date): bool
    {
        $date = is_string($date) ? \Carbon\Carbon::parse($date) : $date;
        return $date->between($this->start_date, $this->end_date);
    }

    /**
     * Get the effective price for this availability period
     */
    public function getEffectivePriceAttribute(): float
    {
        return $this->price_per_night ?? $this->property->price_per_night;
    }
}
