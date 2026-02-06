@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="overflow-hidden rounded-xl bg-white px-4 py-5 shadow-sm ring-1 ring-slate-900/5 sm:p-6">
            <dt class="truncate text-sm font-medium text-slate-500">Total Vehicles</dt>
            <dd class="mt-1 flex items-baseline justify-between">
                <span class="text-3xl font-bold tracking-tight text-slate-900">{{ $stats['total_vehicles'] }}</span>
                <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600">
                    {{ $stats['active_vehicles'] }} active
                </span>
            </dd>
        </div>

        <div class="overflow-hidden rounded-xl bg-white px-4 py-5 shadow-sm ring-1 ring-slate-900/5 sm:p-6">
            <dt class="truncate text-sm font-medium text-slate-500">In Repair</dt>
            <dd class="mt-1 flex items-baseline justify-between">
                <span class="text-3xl font-bold tracking-tight text-slate-900">{{ $stats['in_repair'] }}</span>
                <span class="inline-flex items-center rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-700">
                    <svg class="mr-1 h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                    </svg>
                    needs attention
                </span>
            </dd>
        </div>

        <div class="overflow-hidden rounded-xl bg-white px-4 py-5 shadow-sm ring-1 ring-slate-900/5 sm:p-6">
            <dt class="truncate text-sm font-medium text-slate-500">Maintenance Alerts</dt>
            <dd class="mt-1 flex items-baseline justify-between">
                <span class="text-3xl font-bold tracking-tight {{ count($alerts) > 0 ? 'text-red-600' : 'text-slate-900' }}">{{ count($alerts) }}</span>
                @php
                    $overdue = collect($alerts)->where('status', 'overdue')->count();
                @endphp
                @if($overdue > 0)
                    <span class="inline-flex items-center rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-700">
                        {{ $overdue }} overdue
                    </span>
                @else
                    <span class="inline-flex items-center rounded-full bg-fleet-100 px-2 py-1 text-xs font-medium text-fleet-700">
                        all good
                    </span>
                @endif
            </dd>
        </div>

        <div class="overflow-hidden rounded-xl bg-white px-4 py-5 shadow-sm ring-1 ring-slate-900/5 sm:p-6">
            <dt class="truncate text-sm font-medium text-slate-500">Total Maintenance Cost</dt>
            <dd class="mt-1 flex items-baseline justify-between">
                <span class="text-3xl font-bold tracking-tight text-slate-900">${{ number_format($stats['total_maintenance_cost'], 0) }}</span>
                <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-1 text-xs font-medium text-slate-600">
                    all time
                </span>
            </dd>
        </div>
    </div>

    <!-- Fleet by Type -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @foreach($byType as $type => $count)
        <div class="bg-white rounded-lg px-4 py-3 shadow-sm ring-1 ring-slate-900/5 flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100">
                @if($type === 'truck')
                    <svg class="h-5 w-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                    </svg>
                @elseif($type === 'trailer')
                    <svg class="h-5 w-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                    </svg>
                @else
                    <svg class="h-5 w-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-2.25-1.313M21 7.5v2.25m0-2.25l-2.25 1.313M3 7.5l2.25-1.313M3 7.5l2.25 1.313M3 7.5v2.25m9 3l2.25-1.313M12 12.75l-2.25-1.313M12 12.75V15m0 6.75l2.25-1.313M12 21.75V19.5m0 2.25l-2.25-1.313m0-16.875L12 2.25l2.25 1.313M21 14.25v2.25l-2.25 1.313m-13.5 0L3 16.5v-2.25"/>
                    </svg>
                @endif
            </div>
            <div>
                <p class="text-sm font-medium text-slate-900">{{ $count }}</p>
                <p class="text-xs text-slate-500">{{ ucfirst(str_replace('_', ' ', $type)) }}{{ $count > 1 ? 's' : '' }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Maintenance Alerts -->
        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5">
            <div class="border-b border-slate-100 px-6 py-4">
                <h2 class="text-base font-semibold text-slate-900">Maintenance Alerts</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse(array_slice($alerts, 0, 8) as $alert)
                    <a href="{{ route('vehicles.show', $alert['vehicle']) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50 transition-colors">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full {{ $alert['status'] === 'overdue' ? 'bg-red-100' : 'bg-amber-100' }}">
                            @if($alert['status'] === 'overdue')
                                <svg class="h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                                </svg>
                            @else
                                <svg class="h-5 w-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-13a.75.75 0 00-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 000-1.5h-3.25V5z" clip-rule="evenodd"/>
                                </svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-900 truncate">{{ $alert['rule']->name }}</p>
                            <p class="text-sm text-slate-500 truncate">{{ $alert['vehicle']->display_name }}</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium {{ $alert['status'] === 'overdue' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $alert['message'] }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-fleet-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-semibold text-slate-900">All caught up!</h3>
                        <p class="mt-1 text-sm text-slate-500">No maintenance alerts at this time.</p>
                    </div>
                @endforelse
            </div>
            @if(count($alerts) > 8)
                <div class="border-t border-slate-100 px-6 py-3">
                    <a href="{{ route('rules.index') }}" class="text-sm font-medium text-fleet-600 hover:text-fleet-700">
                        View all {{ count($alerts) }} alerts &rarr;
                    </a>
                </div>
            @endif
        </div>

        <!-- Recent Service Activity -->
        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5">
            <div class="border-b border-slate-100 px-6 py-4 flex items-center justify-between">
                <h2 class="text-base font-semibold text-slate-900">Recent Service Activity</h2>
                <a href="{{ route('services.create') }}" class="text-sm font-medium text-fleet-600 hover:text-fleet-700">
                    + Log Service
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentServices as $service)
                    <a href="{{ route('vehicles.show', $service->vehicle) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-slate-50 transition-colors">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-{{ $service->category_color }}-100">
                            <svg class="h-5 w-5 text-{{ $service->category_color }}-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-900 truncate">{{ $service->category_label }}</p>
                            <p class="text-sm text-slate-500 truncate">{{ $service->vehicle->display_name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-medium text-slate-900">${{ number_format($service->cost ?? 0, 0) }}</p>
                            <p class="text-xs text-slate-500">{{ $service->service_date->format('M j') }}</p>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-semibold text-slate-900">No service records</h3>
                        <p class="mt-1 text-sm text-slate-500">Get started by logging your first service.</p>
                        <a href="{{ route('services.create') }}" class="mt-4 inline-flex items-center rounded-md bg-fleet-600 px-3 py-2 text-sm font-semibold text-white hover:bg-fleet-500">
                            Log Service
                        </a>
                    </div>
                @endforelse
            </div>
            @if($recentServices->isNotEmpty())
                <div class="border-t border-slate-100 px-6 py-3">
                    <a href="{{ route('services.index') }}" class="text-sm font-medium text-fleet-600 hover:text-fleet-700">
                        View all service history &rarr;
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6">
        <h2 class="text-base font-semibold text-slate-900 mb-4">Quick Actions</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('vehicles.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Add Vehicle
            </a>
            <a href="{{ route('services.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-fleet-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-fleet-500 transition-colors">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63"/>
                </svg>
                Log Service
            </a>
            <a href="{{ route('rules.create') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Add Maintenance Rule
            </a>
            <a href="{{ route('reports.export.services') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                </svg>
                Export CSV
            </a>
        </div>
    </div>
</div>
@endsection
