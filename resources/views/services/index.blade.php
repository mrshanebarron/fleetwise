@extends('layouts.app')

@section('title', 'Service History')
@section('header', 'Service History')

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-4">
        <form method="GET" class="flex flex-wrap items-end gap-4">
            <div class="w-48">
                <label for="vehicle_id" class="block text-sm font-medium text-slate-700 mb-1">Vehicle</label>
                <select name="vehicle_id" id="vehicle_id" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    <option value="">All Vehicles</option>
                    @foreach($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                            {{ $vehicle->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="w-40">
                <label for="category" class="block text-sm font-medium text-slate-700 mb-1">Category</label>
                <select name="category" id="category" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" {{ request('category') === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="w-36">
                <label for="from_date" class="block text-sm font-medium text-slate-700 mb-1">From</label>
                <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}"
                       class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
            </div>
            <div class="w-36">
                <label for="to_date" class="block text-sm font-medium text-slate-700 mb-1">To</label>
                <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}"
                       class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                    Filter
                </button>
                @if(request()->hasAny(['vehicle_id', 'category', 'from_date', 'to_date']))
                    <a href="{{ route('services.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Header -->
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-500">{{ $services->total() }} service record{{ $services->total() !== 1 ? 's' : '' }}</p>
        <div class="flex items-center gap-2">
            <a href="{{ route('reports.export.services', request()->query()) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                </svg>
                Export CSV
            </a>
            <a href="{{ route('services.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-fleet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-fleet-500 transition-colors">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Log Service
            </a>
        </div>
    </div>

    <!-- Service List -->
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Vehicle</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Vendor</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Cost</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider"></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse($services as $service)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">
                            {{ $service->service_date->format('M j, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('vehicles.show', $service->vehicle) }}" class="text-sm font-medium text-slate-900 hover:text-fleet-600">
                                {{ $service->vehicle->name }}
                            </a>
                            <p class="text-xs text-slate-500">{{ $service->vehicle->display_name }}</p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-{{ $service->category_color }}-100 text-{{ $service->category_color }}-700">
                                {{ $service->category_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600 max-w-xs truncate">
                            {{ $service->description }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                            {{ $service->vendor ?? '—' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900 text-right">
                            ${{ number_format($service->cost ?? 0, 2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                            <a href="{{ route('services.edit', $service) }}" class="text-slate-400 hover:text-slate-600">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-semibold text-slate-900">No service records</h3>
                            <p class="mt-1 text-sm text-slate-500">Get started by logging your first service.</p>
                            <a href="{{ route('services.create') }}" class="mt-4 inline-flex items-center rounded-md bg-fleet-600 px-3 py-2 text-sm font-semibold text-white hover:bg-fleet-500">
                                Log Service
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($services->hasPages())
        <div class="border-t border-slate-200 px-6 py-4">
            {{ $services->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
