@extends('layouts.app')

@section('title', 'Edit Service Record')
@section('header')
<div class="flex items-center gap-3">
    <a href="{{ route('vehicles.show', $service->vehicle) }}" class="text-slate-400 hover:text-slate-600">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
        </svg>
    </a>
    Edit Service Record
</div>
@endsection

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('services.update', $service) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6 space-y-6">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Service Details</h3>
                <p class="mt-1 text-sm text-slate-500">Update the service record.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="sm:col-span-2">
                    <label for="vehicle_id" class="block text-sm font-medium text-slate-700">Vehicle *</label>
                    <select name="vehicle_id" id="vehicle_id" required
                            class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $service->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->name }} — {{ $vehicle->display_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="service_date" class="block text-sm font-medium text-slate-700">Service Date *</label>
                    <input type="date" name="service_date" id="service_date" required value="{{ old('service_date', $service->service_date->format('Y-m-d')) }}"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium text-slate-700">Category *</label>
                    <select name="category" id="category" required
                            class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category', $service->category) === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium text-slate-700">Description *</label>
                    <textarea name="description" id="description" required rows="3"
                              class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">{{ old('description', $service->description) }}</textarea>
                </div>

                <div>
                    <label for="vendor" class="block text-sm font-medium text-slate-700">Vendor / Shop</label>
                    <input type="text" name="vendor" id="vendor" value="{{ old('vendor', $service->vendor) }}" placeholder="e.g., Quick Lube Plus"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>

                <div>
                    <label for="cost" class="block text-sm font-medium text-slate-700">Cost</label>
                    <div class="relative mt-1">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <span class="text-slate-500 text-sm">$</span>
                        </div>
                        <input type="number" name="cost" id="cost" value="{{ old('cost', $service->cost) }}" min="0" step="0.01"
                               class="block w-full rounded-lg border-slate-300 pl-7 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    </div>
                </div>

                <div>
                    <label for="meter_at_service" class="block text-sm font-medium text-slate-700">Meter Reading at Service</label>
                    <input type="number" name="meter_at_service" id="meter_at_service" value="{{ old('meter_at_service', $service->meter_at_service) }}" min="0"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('Delete this service record?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg border border-red-300 bg-white px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">
                    Delete
                </button>
            </form>

            <div class="flex items-center gap-4">
                <a href="{{ route('vehicles.show', $service->vehicle) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit" class="rounded-lg bg-fleet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-fleet-500">
                    Save Changes
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
