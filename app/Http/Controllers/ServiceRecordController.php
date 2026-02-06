<?php

namespace App\Http\Controllers;

use App\Models\ServiceRecord;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class ServiceRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceRecord::with('vehicle');

        // Filter by vehicle
        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('service_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('service_date', '<=', $request->to_date);
        }

        $services = $query->orderBy('service_date', 'desc')->paginate(20);
        $vehicles = Vehicle::orderBy('name')->get();
        $categories = ServiceRecord::CATEGORIES;

        return view('services.index', compact('services', 'vehicles', 'categories'));
    }

    public function create(Request $request)
    {
        $vehicles = Vehicle::orderBy('name')->get();
        $categories = ServiceRecord::CATEGORIES;
        $selectedVehicle = $request->vehicle_id ? Vehicle::find($request->vehicle_id) : null;

        return view('services.create', compact('vehicles', 'categories', 'selectedVehicle'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'service_date' => 'required|date',
            'category' => 'required|string',
            'vendor' => 'nullable|string|max:255',
            'cost' => 'nullable|numeric|min:0',
            'description' => 'required|string',
            'meter_at_service' => 'nullable|integer|min:0',
        ]);

        $service = ServiceRecord::create($validated);

        // Update vehicle's current meter if this reading is higher
        $vehicle = Vehicle::find($validated['vehicle_id']);
        if (!empty($validated['meter_at_service']) && $validated['meter_at_service'] > $vehicle->current_meter) {
            $vehicle->update(['current_meter' => $validated['meter_at_service']]);
        }

        return redirect()->route('vehicles.show', $validated['vehicle_id'])
            ->with('success', 'Service record added successfully.');
    }

    public function show(ServiceRecord $service)
    {
        return view('services.show', compact('service'));
    }

    public function edit(ServiceRecord $service)
    {
        $vehicles = Vehicle::orderBy('name')->get();
        $categories = ServiceRecord::CATEGORIES;

        return view('services.edit', compact('service', 'vehicles', 'categories'));
    }

    public function update(Request $request, ServiceRecord $service)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'service_date' => 'required|date',
            'category' => 'required|string',
            'vendor' => 'nullable|string|max:255',
            'cost' => 'nullable|numeric|min:0',
            'description' => 'required|string',
            'meter_at_service' => 'nullable|integer|min:0',
        ]);

        $service->update($validated);

        return redirect()->route('vehicles.show', $service->vehicle_id)
            ->with('success', 'Service record updated successfully.');
    }

    public function destroy(ServiceRecord $service)
    {
        $vehicleId = $service->vehicle_id;
        $service->delete();

        return redirect()->route('vehicles.show', $vehicleId)
            ->with('success', 'Service record deleted successfully.');
    }
}
