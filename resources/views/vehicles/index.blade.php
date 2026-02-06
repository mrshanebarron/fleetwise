@extends('layouts.app')

@section('title', 'Vehicles')
@section('header', 'Fleet Vehicles')

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-4">
        <form method="GET" class="flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[200px]">
                <label for="search" class="block text-sm font-medium text-slate-700 mb-1">Search</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Name, make, model, VIN..."
                       class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
            </div>
            <div class="w-40">
                <label for="type" class="block text-sm font-medium text-slate-700 mb-1">Type</label>
                <select name="type" id="type" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    <option value="">All Types</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="w-40">
                <label for="status" class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                <select name="status" id="status" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="w-40">
                <label for="branch" class="block text-sm font-medium text-slate-700 mb-1">Branch</label>
                <select name="branch" id="branch" class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch }}" {{ request('branch') === $branch ? 'selected' : '' }}>
                            {{ $branch }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'type', 'status', 'branch']))
                    <a href="{{ route('vehicles.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Header -->
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-500">{{ $vehicles->count() }} vehicle{{ $vehicles->count() !== 1 ? 's' : '' }}</p>
        <a href="{{ route('vehicles.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-fleet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-fleet-500 transition-colors">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Add Vehicle
        </a>
    </div>

    <!-- Vehicle Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse($vehicles as $vehicle)
            <a href="{{ route('vehicles.show', $vehicle) }}" class="group bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden hover:shadow-md hover:ring-fleet-200 transition-all">
                <div class="p-5">
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-slate-100 group-hover:bg-fleet-50 transition-colors">
                                @if($vehicle->type === 'truck')
                                    <svg class="h-6 w-6 text-slate-600 group-hover:text-fleet-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                                    </svg>
                                @elseif($vehicle->type === 'trailer')
                                    <svg class="h-6 w-6 text-slate-600 group-hover:text-fleet-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                                    </svg>
                                @else
                                    <svg class="h-6 w-6 text-slate-600 group-hover:text-fleet-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-2.25-1.313M21 7.5v2.25m0-2.25l-2.25 1.313M3 7.5l2.25-1.313M3 7.5l2.25 1.313M3 7.5v2.25m9 3l2.25-1.313M12 12.75l-2.25-1.313M12 12.75V15m0 6.75l2.25-1.313M12 21.75V19.5m0 2.25l-2.25-1.313m0-16.875L12 2.25l2.25 1.313M21 14.25v2.25l-2.25 1.313m-13.5 0L3 16.5v-2.25"/>
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-900">{{ $vehicle->name }}</h3>
                                <p class="text-sm text-slate-500">{{ $vehicle->display_name }}</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium bg-{{ $vehicle->status_color }}-100 text-{{ $vehicle->status_color }}-700">
                            {{ ucfirst(str_replace('_', ' ', $vehicle->status)) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-slate-500">{{ $vehicle->meter_label }}</p>
                            <p class="font-medium text-slate-900">{{ number_format($vehicle->current_meter) }}</p>
                        </div>
                        <div>
                            <p class="text-slate-500">Branch</p>
                            <p class="font-medium text-slate-900">{{ $vehicle->branch ?? '—' }}</p>
                        </div>
                    </div>

                    @php
                        $alerts = $vehicle->upcoming_maintenance;
                        $overdueCount = collect($alerts)->where('status', 'overdue')->count();
                        $dueSoonCount = collect($alerts)->where('status', 'due_soon')->count();
                    @endphp

                    @if($overdueCount > 0 || $dueSoonCount > 0)
                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center gap-2">
                            @if($overdueCount > 0)
                                <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-700">
                                    <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $overdueCount }} overdue
                                </span>
                            @endif
                            @if($dueSoonCount > 0)
                                <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-700">
                                    <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-13a.75.75 0 00-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 000-1.5h-3.25V5z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $dueSoonCount }} due soon
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </a>
        @empty
            <div class="col-span-full bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                </svg>
                <h3 class="mt-2 text-sm font-semibold text-slate-900">No vehicles found</h3>
                <p class="mt-1 text-sm text-slate-500">Get started by adding your first vehicle.</p>
                <a href="{{ route('vehicles.create') }}" class="mt-4 inline-flex items-center rounded-md bg-fleet-600 px-3 py-2 text-sm font-semibold text-white hover:bg-fleet-500">
                    Add Vehicle
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection
