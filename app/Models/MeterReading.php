<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeterReading extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'reading' => 'integer',
        'reading_date' => 'date',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    protected static function booted(): void
    {
        static::created(function (MeterReading $reading) {
            // Update vehicle's current meter if this is the latest reading
            $vehicle = $reading->vehicle;
            $latestReading = $vehicle->meterReadings()->orderBy('reading_date', 'desc')->first();
            if ($latestReading && $latestReading->id === $reading->id) {
                $vehicle->update(['current_meter' => $reading->reading]);
            }
        });
    }
}
