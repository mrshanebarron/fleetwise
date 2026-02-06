<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRule;
use App\Models\ServiceRecord;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class MaintenanceRuleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('maintenanceRules')->get();

        return view('maintenance.index', compact('vehicles'));
    }

    public function create(Request $request)
    {
        $vehicles = Vehicle::orderBy('name')->get();
        $categories = ServiceRecord::CATEGORIES;
        $selectedVehicle = $request->vehicle_id ? Vehicle::find($request->vehicle_id) : null;

        return view('maintenance.create', compact('vehicles', 'categories', 'selectedVehicle'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'meter_interval' => 'nullable|integer|min:1',
            'day_interval' => 'nullable|integer|min:1',
            'last_meter' => 'nullable|integer|min:0',
            'last_service_date' => 'nullable|date',
        ]);

        // At least one interval must be set
        if (empty($validated['meter_interval']) && empty($validated['day_interval'])) {
            return back()->withErrors(['meter_interval' => 'You must set either a mileage/hour interval or a day interval.']);
        }

        MaintenanceRule::create($validated);

        return redirect()->route('vehicles.show', $validated['vehicle_id'])
            ->with('success', 'Maintenance rule created successfully.');
    }

    public function show(MaintenanceRule $rule)
    {
        return view('maintenance.show', compact('rule'));
    }

    public function edit(MaintenanceRule $rule)
    {
        $categories = ServiceRecord::CATEGORIES;

        return view('maintenance.edit', compact('rule', 'categories'));
    }

    public function update(Request $request, MaintenanceRule $rule)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'meter_interval' => 'nullable|integer|min:1',
            'day_interval' => 'nullable|integer|min:1',
            'last_meter' => 'nullable|integer|min:0',
            'last_service_date' => 'nullable|date',
            'active' => 'boolean',
        ]);

        $validated['active'] = $request->has('active');

        $rule->update($validated);

        return redirect()->route('vehicles.show', $rule->vehicle_id)
            ->with('success', 'Maintenance rule updated successfully.');
    }

    public function destroy(MaintenanceRule $rule)
    {
        $vehicleId = $rule->vehicle_id;
        $rule->delete();

        return redirect()->route('vehicles.show', $vehicleId)
            ->with('success', 'Maintenance rule deleted.');
    }
}
