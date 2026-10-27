<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id',
        'title',
        'description',
        'duration_days',
        'price_per_person',
        'departure_date',
        'return_date',
        'capacity',
        'image',
        'program',
        'included_services',
        'excluded_services',
        'accommodation',
        'transport',
        'hotel_name',
        'hotel_description',
        'hotel_image',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'duration_days' => 'integer',
            'price_per_person' => 'decimal:2',
            'departure_date' => 'date',
            'return_date' => 'date',
            'capacity' => 'integer',
        ];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(TripImage::class)->orderBy('position');
    }
}