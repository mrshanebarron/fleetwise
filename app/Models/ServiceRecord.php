<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceRecord extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'service_date' => 'date',
        'cost' => 'decimal:2',
        'meter_at_service' => 'integer',
    ];

    public const CATEGORIES = [
        'oil_change' => 'Oil Change',
        'tires' => 'Tires',
        'brakes' => 'Brakes',
        'inspection' => 'Inspection',
        'transmission' => 'Transmission',
        'filters' => 'Filters',
        'fluids' => 'Fluids',
        'electrical' => 'Electrical',
        'repair' => 'Repair',
        'other' => 'Other',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function getCategoryColorAttribute(): string
    {
        return match($this->category) {
            'oil_change' => 'amber',
            'tires' => 'slate',
            'brakes' => 'red',
            'inspection' => 'blue',
            'transmission' => 'purple',
            'filters' => 'cyan',
            'fluids' => 'sky',
            'electrical' => 'yellow',
            'repair' => 'orange',
            default => 'gray',
        };
    }

    protected static function booted(): void
    {
        static::created(function (ServiceRecord $record) {
            // Update any matching maintenance rules
            $vehicle = $record->vehicle;
            $rules = $vehicle->maintenanceRules()
                ->where('category', $record->category)
                ->where('active', true)
                ->get();

            foreach ($rules as $rule) {
                $rule->update([
                    'last_service_date' => $record->service_date,
                    'last_meter' => $record->meter_at_service ?? $vehicle->current_meter,
                ]);
            }
        });
    }
}
