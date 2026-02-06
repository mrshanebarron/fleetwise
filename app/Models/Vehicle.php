<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Vehicle extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'year' => 'integer',
        'current_meter' => 'integer',
    ];

    public function meterReadings(): HasMany
    {
        return $this->hasMany(MeterReading::class)->orderBy('reading_date', 'desc');
    }

    public function serviceRecords(): HasMany
    {
        return $this->hasMany(ServiceRecord::class)->orderBy('service_date', 'desc');
    }

    public function maintenanceRules(): HasMany
    {
        return $this->hasMany(MaintenanceRule::class);
    }

    public function getDisplayNameAttribute(): string
    {
        $parts = [];
        if ($this->year) $parts[] = $this->year;
        if ($this->make) $parts[] = $this->make;
        if ($this->model) $parts[] = $this->model;

        return count($parts) ? implode(' ', $parts) : $this->name;
    }

    public function getMeterLabelAttribute(): string
    {
        return $this->meter_type === 'hours' ? 'Hours' : 'Miles';
    }

    public function getFormattedMeterAttribute(): string
    {
        return number_format($this->current_meter) . ' ' . strtolower($this->meter_label);
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'active' => 'emerald',
            'in_repair' => 'amber',
            'sold' => 'slate',
            'retired' => 'slate',
            default => 'slate',
        };
    }

    public function getTotalMaintenanceCostAttribute(): float
    {
        return $this->serviceRecords()->sum('cost') ?? 0;
    }

    public function getUpcomingMaintenanceAttribute(): array
    {
        $upcoming = [];

        foreach ($this->maintenanceRules()->where('active', true)->get() as $rule) {
            $status = $rule->getStatus($this->current_meter);
            if ($status['status'] !== 'ok') {
                $upcoming[] = [
                    'rule' => $rule,
                    'status' => $status['status'],
                    'message' => $status['message'],
                    'urgency' => $status['status'] === 'overdue' ? 0 : 1,
                ];
            }
        }

        usort($upcoming, fn($a, $b) => $a['urgency'] <=> $b['urgency']);

        return $upcoming;
    }
}
