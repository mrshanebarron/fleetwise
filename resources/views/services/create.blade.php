@extends('layouts.app')

@section('title', 'Log Service')
@section('header')
<div class="flex items-center gap-3">
    <a href="{{ $selectedVehicle ? route('vehicles.show', $selectedVehicle) : route('services.index') }}" class="text-slate-400 hover:text-slate-600">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
        </svg>
    </a>
    Log Service
</div>
@endsection

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('services.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6 space-y-6">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Service Details</h3>
                <p class="mt-1 text-sm text-slate-500">Log maintenance or repair work.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="sm:col-span-2">
                    <label for="vehicle_id" class="block text-sm font-medium text-slate-700">Vehicle *</label>
                    <select name="vehicle_id" id="vehicle_id" required
                            class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm @error('vehicle_id') border-red-300 @enderror">
                        <option value="">Select a vehicle</option>
                        @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $selectedVehicle?->id) == $vehicle->id ? 'selected' : '' }}>
                                {{ $vehicle->name }} — {{ $vehicle->display_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('vehicle_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="service_date" class="block text-sm font-medium text-slate-700">Service Date *</label>
                    <input type="date" name="service_date" id="service_date" required value="{{ old('service_date', date('Y-m-d')) }}"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm @error('service_date') border-red-300 @enderror">
                    @error('service_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium text-slate-700">Category *</label>
                    <select name="category" id="category" required
                            class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category') === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium text-slate-700">Description *</label>
                    <textarea name="description" id="description" required rows="3" placeholder="Describe the work performed..."
                              class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm @error('description') border-red-300 @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="vendor" class="block text-sm font-medium text-slate-700">Vendor / Shop</label>
                    <input type="text" name="vendor" id="vendor" value="{{ old('vendor') }}" placeholder="e.g., Quick Lube Plus"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>

                <div>
                    <label for="cost" class="block text-sm font-medium text-slate-700">Cost</label>
                    <div class="relative mt-1">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                            <span class="text-slate-500 text-sm">$</span>
                        </div>
                        <input type="number" name="cost" id="cost" value="{{ old('cost') }}" min="0" step="0.01" placeholder="0.00"
                               class="block w-full rounded-lg border-slate-300 pl-7 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    </div>
                </div>

                <div>
                    <label for="meter_at_service" class="block text-sm font-medium text-slate-700">Meter Reading at Service</label>
                    <input type="number" name="meter_at_service" id="meter_at_service" value="{{ old('meter_at_service', $selectedVehicle?->current_meter) }}" min="0" placeholder="Odometer or hours"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    <p class="mt-1 text-xs text-slate-500">Leave blank if unknown. Will update vehicle's current meter if higher.</p>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4">
            <a href="{{ $selectedVehicle ? route('vehicles.show', $selectedVehicle) : route('services.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancel
            </a>
            <button type="submit" class="rounded-lg bg-fleet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-fleet-500">
                Log Service
            </button>
        </div>
    </form>
</div>
@endsection
