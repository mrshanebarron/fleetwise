@extends('layouts.app')

@section('title', 'Add Maintenance Rule')
@section('header')
<div class="flex items-center gap-3">
    <a href="{{ $selectedVehicle ? route('vehicles.show', $selectedVehicle) : route('rules.index') }}" class="text-slate-400 hover:text-slate-600">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
        </svg>
    </a>
    Add Maintenance Rule
</div>
@endsection

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('rules.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6 space-y-6">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Rule Details</h3>
                <p class="mt-1 text-sm text-slate-500">Set up a preventative maintenance schedule.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="sm:col-span-2">
                    <label for="vehicle_id" class="block text-sm font-medium text-slate-700">Vehicle *</label>
                    <select name="vehicle_id" id="vehicle_id" required
                            class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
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
                    <label for="name" class="block text-sm font-medium text-slate-700">Rule Name *</label>
                    <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="e.g., Oil Change"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    @error('name')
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
                    <p class="mt-1 text-xs text-slate-500">Service records with this category will update this rule.</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6 space-y-6">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Intervals</h3>
                <p class="mt-1 text-sm text-slate-500">Set at least one interval. Both can be used together (whichever comes first).</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="meter_interval" class="block text-sm font-medium text-slate-700">Mileage / Hour Interval</label>
                    <input type="number" name="meter_interval" id="meter_interval" value="{{ old('meter_interval') }}" min="1" placeholder="e.g., 5000"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    <p class="mt-1 text-xs text-slate-500">Miles or hours between service</p>
                    @error('meter_interval')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="day_interval" class="block text-sm font-medium text-slate-700">Day Interval</label>
                    <input type="number" name="day_interval" id="day_interval" value="{{ old('day_interval') }}" min="1" placeholder="e.g., 90"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    <p class="mt-1 text-xs text-slate-500">Days between service</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6 space-y-6">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Last Service (Optional)</h3>
                <p class="mt-1 text-sm text-slate-500">If you know when this was last done, enter it here.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="last_meter" class="block text-sm font-medium text-slate-700">Meter at Last Service</label>
                    <input type="number" name="last_meter" id="last_meter" value="{{ old('last_meter') }}" min="0" placeholder="e.g., 45000"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>

                <div>
                    <label for="last_service_date" class="block text-sm font-medium text-slate-700">Last Service Date</label>
                    <input type="date" name="last_service_date" id="last_service_date" value="{{ old('last_service_date') }}"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4">
            <a href="{{ $selectedVehicle ? route('vehicles.show', $selectedVehicle) : route('rules.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancel
            </a>
            <button type="submit" class="rounded-lg bg-fleet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-fleet-500">
                Create Rule
            </button>
        </div>
    </form>
</div>
@endsection
