<?php

namespace App\Services;

use App\Models\Property;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class PropertyService
{
    /**
     * Get properties with filters
     */
    public function getProperties(array $filters = []): LengthAwarePaginator
    {
        $query = Property::query();

        // Apply location filter
        if (!empty($filters['location'])) {
            $query->where('location', 'like', '%' . $filters['location'] . '%');
        }

        // Apply price filter
        if (!empty($filters['price'])) {
            $query->where('price_per_night', '<=', $filters['price']);
        }

        // Apply date filter (check availability)
        if (!empty($filters['date'])) {
            $date = $filters['date'];
            $query->whereHas('availabilities', function (Builder $q) use ($date) {
                $q->where('start_date', '<=', $date)
                    ->where('end_date', '>=', $date);
            });
        }

        return $query->with(['availabilities', 'bookings' => function ($q) {
            $q->where('status', 'confirmed');
        }])->paginate(12);
    }

    /**
     * Get property by ID with relationships
     */
    public function getProperty(int $id): Property
    {
        return Property::with(['availabilities', 'bookings' => function ($q) {
            $q->where('status', 'confirmed');
        }])->findOrFail($id);
    }

    /**
     * Create a new property
     */
    public function createProperty(array $data): Property
    {
        return Property::create($data);
    }

    /**
     * Update property
     */
    public function updateProperty(int $id, array $data): Property
    {
        $property = Property::findOrFail($id);
        $property->update($data);
        return $property;
    }

    /**
     * Delete property
     */
    public function deleteProperty(int $id): bool
    {
        $property = Property::findOrFail($id);
        return $property->delete();
    }

    /**
     * Add availability to property
     */
    public function addAvailability(int $propertyId, array $data): void
    {
        $property = Property::findOrFail($propertyId);
        $property->availabilities()->create($data);
    }
}

