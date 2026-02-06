@extends('layouts.app')

@section('title', 'Edit Maintenance Rule')
@section('header')
<div class="flex items-center gap-3">
    <a href="{{ route('vehicles.show', $rule->vehicle) }}" class="text-slate-400 hover:text-slate-600">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
        </svg>
    </a>
    Edit Maintenance Rule
</div>
@endsection

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('rules.update', $rule) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6 space-y-6">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Rule Details</h3>
                <p class="mt-1 text-sm text-slate-500">For {{ $rule->vehicle->name }} — {{ $rule->vehicle->display_name }}</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Rule Name *</label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $rule->name) }}"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>

                <div>
                    <label for="category" class="block text-sm font-medium text-slate-700">Category *</label>
                    <select name="category" id="category" required
                            class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category', $rule->category) === $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="active" value="1" {{ old('active', $rule->active) ? 'checked' : '' }}
                               class="rounded border-slate-300 text-fleet-600 focus:ring-fleet-500">
                        <span class="text-sm font-medium text-slate-700">Rule is active</span>
                    </label>
                    <p class="mt-1 text-xs text-slate-500">Disabled rules won't generate alerts.</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6 space-y-6">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Intervals</h3>
                <p class="mt-1 text-sm text-slate-500">At least one interval is required.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="meter_interval" class="block text-sm font-medium text-slate-700">{{ $rule->vehicle->meter_label }} Interval</label>
                    <input type="number" name="meter_interval" id="meter_interval" value="{{ old('meter_interval', $rule->meter_interval) }}" min="1"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>

                <div>
                    <label for="day_interval" class="block text-sm font-medium text-slate-700">Day Interval</label>
                    <input type="number" name="day_interval" id="day_interval" value="{{ old('day_interval', $rule->day_interval) }}" min="1"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6 space-y-6">
            <div>
                <h3 class="text-base font-semibold text-slate-900">Last Service</h3>
                <p class="mt-1 text-sm text-slate-500">Updated automatically when service records are logged.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="last_meter" class="block text-sm font-medium text-slate-700">Meter at Last Service</label>
                    <input type="number" name="last_meter" id="last_meter" value="{{ old('last_meter', $rule->last_meter) }}" min="0"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>

                <div>
                    <label for="last_service_date" class="block text-sm font-medium text-slate-700">Last Service Date</label>
                    <input type="date" name="last_service_date" id="last_service_date" value="{{ old('last_service_date', $rule->last_service_date?->format('Y-m-d')) }}"
                           class="mt-1 block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <form action="{{ route('rules.destroy', $rule) }}" method="POST" onsubmit="return confirm('Delete this maintenance rule?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg border border-red-300 bg-white px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">
                    Delete Rule
                </button>
            </form>

            <div class="flex items-center gap-4">
                <a href="{{ route('vehicles.show', $rule->vehicle) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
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
