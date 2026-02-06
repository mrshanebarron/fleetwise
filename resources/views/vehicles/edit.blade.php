@extends('layouts.app')

@section('title', 'Edit ' . $vehicle->name)
@section('header')
<div class="flex items-center gap-3">
    <a href="{{ route('vehicles.show', $vehicle) }}" class="text-slate-400 hover:text-slate-600">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
        </svg>
    </a>
    Edit {{ $vehicle->name }}
</div>
@endsection

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('vehicles.update', $vehicle) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6 space-y-6">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Vehicle Information</h3>
                <p class="mt-1 text-sm text-slate-500">Basic details about the vehicle or equipment.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-sm font-medium text-slate-700">Name / ID *</label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $vehicle->name) }}" placeholder="e.g., Truck 1, Skid Steer A"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm @error('name') border-red-300 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-slate-700">Type *</label>
                    <select name="type" id="type" required
                            class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                        @foreach($types as $type)
                            <option value="{{ $type }}" {{ old('type', $vehicle->type) === $type ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $type)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700">Status *</label>
                    <select name="status" id="status" required
                            class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                        <option value="active" {{ old('status', $vehicle->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="in_repair" {{ old('status', $vehicle->status) === 'in_repair' ? 'selected' : '' }}>In Repair</option>
                        <option value="sold" {{ old('status', $vehicle->status) === 'sold' ? 'selected' : '' }}>Sold</option>
                        <option value="retired" {{ old('status', $vehicle->status) === 'retired' ? 'selected' : '' }}>Retired</option>
                    </select>
                </div>

                <div>
                    <label for="year" class="block text-sm font-medium text-slate-700">Year</label>
                    <input type="number" name="year" id="year" value="{{ old('year', $vehicle->year) }}" min="1900" max="{{ date('Y') + 1 }}" placeholder="{{ date('Y') }}"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>

                <div>
                    <label for="make" class="block text-sm font-medium text-slate-700">Make</label>
                    <input type="text" name="make" id="make" value="{{ old('make', $vehicle->make) }}" placeholder="e.g., Ford, Bobcat"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>

                <div>
                    <label for="model" class="block text-sm font-medium text-slate-700">Model</label>
                    <input type="text" name="model" id="model" value="{{ old('model', $vehicle->model) }}" placeholder="e.g., F-250, S650"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>

                <div>
                    <label for="branch" class="block text-sm font-medium text-slate-700">Branch / Location</label>
                    <input type="text" name="branch" id="branch" value="{{ old('branch', $vehicle->branch) }}" placeholder="e.g., Main Yard" list="branch-list"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    <datalist id="branch-list">
                        @foreach($branches as $branch)
                            <option value="{{ $branch }}">
                        @endforeach
                    </datalist>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6 space-y-6">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Identification</h3>
                <p class="mt-1 text-sm text-slate-500">VIN, serial number, and license plate.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="vin" class="block text-sm font-medium text-slate-700">VIN</label>
                    <input type="text" name="vin" id="vin" value="{{ old('vin', $vehicle->vin) }}" maxlength="17" placeholder="17-character VIN"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm font-mono">
                </div>

                <div>
                    <label for="serial_number" class="block text-sm font-medium text-slate-700">Serial Number</label>
                    <input type="text" name="serial_number" id="serial_number" value="{{ old('serial_number', $vehicle->serial_number) }}" placeholder="For equipment"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm font-mono">
                </div>

                <div>
                    <label for="license_plate" class="block text-sm font-medium text-slate-700">License Plate</label>
                    <input type="text" name="license_plate" id="license_plate" value="{{ old('license_plate', $vehicle->license_plate) }}" placeholder="ABC-1234"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm font-mono uppercase">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6 space-y-6">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Meter Tracking</h3>
                <p class="mt-1 text-sm text-slate-500">Configure how usage is tracked.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="meter_type" class="block text-sm font-medium text-slate-700">Meter Type *</label>
                    <select name="meter_type" id="meter_type" required
                            class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                        <option value="odometer" {{ old('meter_type', $vehicle->meter_type) === 'odometer' ? 'selected' : '' }}>Odometer (Miles)</option>
                        <option value="hours" {{ old('meter_type', $vehicle->meter_type) === 'hours' ? 'selected' : '' }}>Engine Hours</option>
                    </select>
                </div>

                <div>
                    <label for="current_meter" class="block text-sm font-medium text-slate-700">Current Reading</label>
                    <input type="number" name="current_meter" id="current_meter" value="{{ old('current_meter', $vehicle->current_meter) }}" min="0"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6 space-y-6">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Notes</h3>
            </div>

            <div>
                <textarea name="notes" id="notes" rows="3" placeholder="Any additional notes about this vehicle..."
                          class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">{{ old('notes', $vehicle->notes) }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('vehicles.show', $vehicle) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancel
            </a>
            <button type="submit" class="rounded-lg bg-fleet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-fleet-500">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
