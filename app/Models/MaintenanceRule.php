<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class MaintenanceRule extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'meter_interval' => 'integer',
        'day_interval' => 'integer',
        'last_meter' => 'integer',
        'last_service_date' => 'date',
        'active' => 'boolean',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function getStatus(int $currentMeter): array
    {
        $meterStatus = $this->getMeterStatus($currentMeter);
        $timeStatus = $this->getTimeStatus();

        // Return the worse status
        if ($meterStatus['status'] === 'overdue' || $timeStatus['status'] === 'overdue') {
            return [
                'status' => 'overdue',
                'message' => $meterStatus['status'] === 'overdue' ? $meterStatus['message'] : $timeStatus['message'],
            ];
        }

        if ($meterStatus['status'] === 'due_soon' || $timeStatus['status'] === 'due_soon') {
            return [
                'status' => 'due_soon',
                'message' => $meterStatus['status'] === 'due_soon' ? $meterStatus['message'] : $timeStatus['message'],
            ];
        }

        return ['status' => 'ok', 'message' => 'Up to date'];
    }

    protected function getMeterStatus(int $currentMeter): array
    {
        if (!$this->meter_interval) {
            return ['status' => 'ok', 'message' => ''];
        }

        $lastMeter = $this->last_meter ?? 0;
        $nextDue = $lastMeter + $this->meter_interval;
        $remaining = $nextDue - $currentMeter;
        $threshold = $this->meter_interval * 0.1; // 10% warning threshold

        $unit = $this->vehicle->meter_type === 'hours' ? 'hours' : 'miles';

        if ($remaining <= 0) {
            return [
                'status' => 'overdue',
                'message' => 'Overdue by ' . number_format(abs($remaining)) . ' ' . $unit,
            ];
        }

        if ($remaining <= $threshold) {
            return [
                'status' => 'due_soon',
                'message' => 'Due in ' . number_format($remaining) . ' ' . $unit,
            ];
        }

        return ['status' => 'ok', 'message' => number_format($remaining) . ' ' . $unit . ' remaining'];
    }

    protected function getTimeStatus(): array
    {
        if (!$this->day_interval) {
            return ['status' => 'ok', 'message' => ''];
        }

        $lastDate = $this->last_service_date ?? $this->created_at;
        $nextDue = Carbon::parse($lastDate)->addDays($this->day_interval);
        $daysRemaining = Carbon::now()->diffInDays($nextDue, false);
        $threshold = max(7, $this->day_interval * 0.1); // 10% or 7 days warning

        if ($daysRemaining <= 0) {
            return [
                'status' => 'overdue',
                'message' => 'Overdue by ' . abs($daysRemaining) . ' days',
            ];
        }

        if ($daysRemaining <= $threshold) {
            return [
                'status' => 'due_soon',
                'message' => 'Due in ' . $daysRemaining . ' days',
            ];
        }

        return ['status' => 'ok', 'message' => $daysRemaining . ' days remaining'];
    }

    public function getNextDueMeterAttribute(): ?int
    {
        if (!$this->meter_interval) return null;
        return ($this->last_meter ?? 0) + $this->meter_interval;
    }

    public function getNextDueDateAttribute(): ?Carbon
    {
        if (!$this->day_interval) return null;
        $lastDate = $this->last_service_date ?? $this->created_at;
        return Carbon::parse($lastDate)->addDays($this->day_interval);
    }
}
