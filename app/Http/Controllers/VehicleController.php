<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::with(['maintenanceRules', 'serviceRecords']);

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by branch
        if ($request->filled('branch')) {
            $query->where('branch', $request->branch);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('make', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhere('license_plate', 'like', "%{$search}%")
                  ->orWhere('vin', 'like', "%{$search}%");
            });
        }

        $vehicles = $query->orderBy('name')->get();

        // Get filter options
        $types = Vehicle::distinct()->pluck('type');
        $branches = Vehicle::distinct()->whereNotNull('branch')->pluck('branch');
        $statuses = ['active', 'in_repair', 'sold', 'retired'];

        return view('vehicles.index', compact('vehicles', 'types', 'branches', 'statuses'));
    }

    public function create()
    {
        $types = ['truck', 'skid_steer', 'mower', 'loader', 'trailer', 'other'];
        $branches = Vehicle::distinct()->whereNotNull('branch')->pluck('branch')->toArray();

        return view('vehicles.create', compact('types', 'branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'vin' => 'nullable|string|max:17',
            'serial_number' => 'nullable|string|max:255',
            'license_plate' => 'nullable|string|max:20',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'make' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'branch' => 'nullable|string|max:255',
            'status' => 'required|in:active,in_repair,sold,retired',
            'meter_type' => 'required|in:odometer,hours',
            'current_meter' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['current_meter'] = $validated['current_meter'] ?? 0;

        $vehicle = Vehicle::create($validated);

        return redirect()->route('vehicles.show', $vehicle)
            ->with('success', 'Vehicle added successfully.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['meterReadings', 'serviceRecords', 'maintenanceRules']);

        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        $types = ['truck', 'skid_steer', 'mower', 'loader', 'trailer', 'other'];
        $branches = Vehicle::distinct()->whereNotNull('branch')->pluck('branch')->toArray();

        return view('vehicles.edit', compact('vehicle', 'types', 'branches'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'vin' => 'nullable|string|max:17',
            'serial_number' => 'nullable|string|max:255',
            'license_plate' => 'nullable|string|max:20',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'make' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'branch' => 'nullable|string|max:255',
            'status' => 'required|in:active,in_repair,sold,retired',
            'meter_type' => 'required|in:odometer,hours',
            'current_meter' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $vehicle->update($validated);

        return redirect()->route('vehicles.show', $vehicle)
            ->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle deleted successfully.');
    }
}
