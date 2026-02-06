<?php

namespace App\Http\Controllers;

use App\Models\MeterReading;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class MeterReadingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'reading' => 'required|integer|min:0',
            'reading_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        MeterReading::create($validated);

        return redirect()->route('vehicles.show', $validated['vehicle_id'])
            ->with('success', 'Meter reading logged successfully.');
    }

    public function destroy(MeterReading $meterReading)
    {
        $vehicleId = $meterReading->vehicle_id;
        $meterReading->delete();

        // Recalculate current meter from remaining readings
        $vehicle = Vehicle::find($vehicleId);
        $latestReading = $vehicle->meterReadings()->orderBy('reading_date', 'desc')->first();
        if ($latestReading) {
            $vehicle->update(['current_meter' => $latestReading->reading]);
        }

        return redirect()->route('vehicles.show', $vehicleId)
            ->with('success', 'Meter reading deleted.');
    }
}
