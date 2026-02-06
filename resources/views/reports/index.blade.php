@extends('layouts.app')

@section('title', 'Reports')
@section('header', 'Reports')

@section('content')
<div class="space-y-6">
    <!-- Export Actions -->
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('reports.export.services') }}" class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition-colors">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
            </svg>
            Export Service History
        </a>
        <a href="{{ route('reports.export.vehicles') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
            </svg>
            Export Vehicle List
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Cost by Vehicle -->
        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
            <div class="border-b border-slate-100 px-6 py-4">
                <h3 class="text-base font-semibold text-slate-900">Maintenance Cost by Vehicle</h3>
            </div>
            <div class="divide-y divide-slate-100">
                @php $totalCost = $costByVehicle->sum('total_cost'); @endphp
                @forelse($costByVehicle->take(10) as $item)
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between mb-2">
                        <a href="{{ route('vehicles.show', $item['vehicle']) }}" class="font-medium text-slate-900 hover:text-fleet-600">
                            {{ $item['vehicle']->name }}
                        </a>
                        <span class="font-semibold text-slate-900">${{ number_format($item['total_cost'], 0) }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex-1 bg-slate-100 rounded-full h-2 overflow-hidden">
                            @php $percent = $totalCost > 0 ? ($item['total_cost'] / $totalCost) * 100 : 0; @endphp
                            <div class="bg-fleet-500 h-2 rounded-full" style="width: {{ $percent }}%"></div>
                        </div>
                        <span class="text-xs text-slate-500 w-16 text-right">{{ $item['service_count'] }} services</span>
                    </div>
                </div>
                @empty
                <div class="px-6 py-12 text-center text-sm text-slate-500">
                    No service records yet.
                </div>
                @endforelse
            </div>
            @if($costByVehicle->count() > 10)
            <div class="border-t border-slate-100 px-6 py-3">
                <p class="text-sm text-slate-500">Showing top 10 of {{ $costByVehicle->count() }} vehicles</p>
            </div>
            @endif
        </div>

        <!-- Cost by Category -->
        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
            <div class="border-b border-slate-100 px-6 py-4">
                <h3 class="text-base font-semibold text-slate-900">Cost by Service Category</h3>
            </div>
            <div class="divide-y divide-slate-100">
                @php
                    $totalCategoryCost = $costByCategory->sum('total');
                    $categoryLabels = \App\Models\ServiceRecord::CATEGORIES;
                @endphp
                @forelse($costByCategory as $item)
                <div class="px-6 py-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-medium text-slate-900">{{ $categoryLabels[$item->category] ?? ucfirst($item->category) }}</span>
                        <span class="font-semibold text-slate-900">${{ number_format($item->total, 0) }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex-1 bg-slate-100 rounded-full h-2 overflow-hidden">
                            @php $percent = $totalCategoryCost > 0 ? ($item->total / $totalCategoryCost) * 100 : 0; @endphp
                            <div class="bg-amber-500 h-2 rounded-full" style="width: {{ $percent }}%"></div>
                        </div>
                        <span class="text-xs text-slate-500 w-16 text-right">{{ $item->count }} records</span>
                    </div>
                </div>
                @empty
                <div class="px-6 py-12 text-center text-sm text-slate-500">
                    No service records yet.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Monthly Trend -->
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
        <div class="border-b border-slate-100 px-6 py-4">
            <h3 class="text-base font-semibold text-slate-900">Monthly Maintenance Costs (Last 12 Months)</h3>
        </div>
        <div class="p-6">
            @if($monthlyCosts->isNotEmpty())
            <div class="flex items-end gap-2 h-48">
                @php $maxCost = $monthlyCosts->max('total') ?: 1; @endphp
                @foreach($monthlyCosts as $month)
                <div class="flex-1 flex flex-col items-center gap-2">
                    <div class="w-full flex flex-col items-center justify-end h-36">
                        @php $height = ($month->total / $maxCost) * 100; @endphp
                        <div class="w-full max-w-[40px] bg-fleet-500 rounded-t transition-all hover:bg-fleet-600" style="height: {{ $height }}%"
                             title="${{ number_format($month->total, 0) }}"></div>
                    </div>
                    <span class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($month->month . '-01')->format('M') }}</span>
                </div>
                @endforeach
            </div>
            <div class="mt-4 flex items-center justify-between text-sm text-slate-500">
                <span>{{ \Carbon\Carbon::parse($monthlyCosts->first()->month . '-01')->format('M Y') }}</span>
                <span>{{ \Carbon\Carbon::parse($monthlyCosts->last()->month . '-01')->format('M Y') }}</span>
            </div>
            @else
            <div class="h-48 flex items-center justify-center text-sm text-slate-500">
                No data available for the selected period.
            </div>
            @endif
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6">
            <p class="text-sm text-slate-500">Total Maintenance Spend</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">${{ number_format($costByVehicle->sum('total_cost'), 0) }}</p>
            <p class="text-xs text-slate-500 mt-1">All time</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6">
            <p class="text-sm text-slate-500">Total Service Records</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ number_format($costByVehicle->sum('service_count')) }}</p>
            <p class="text-xs text-slate-500 mt-1">All vehicles</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6">
            <p class="text-sm text-slate-500">Avg Cost per Service</p>
            @php
                $totalServices = $costByVehicle->sum('service_count');
                $avgCost = $totalServices > 0 ? $costByVehicle->sum('total_cost') / $totalServices : 0;
            @endphp
            <p class="text-3xl font-bold text-slate-900 mt-1">${{ number_format($avgCost, 0) }}</p>
            <p class="text-xs text-slate-500 mt-1">Per record</p>
        </div>
    </div>
</div>
@endsection
