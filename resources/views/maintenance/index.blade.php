@extends('layouts.app')

@section('title', 'Maintenance Rules')
@section('header', 'Maintenance Rules')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-500">Preventative maintenance schedules for your fleet</p>
        <a href="{{ route('rules.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-fleet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-fleet-500 transition-colors">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Add Rule
        </a>
    </div>

    <!-- Rules by Vehicle -->
    @foreach($vehicles as $vehicle)
    @if($vehicle->maintenanceRules->count() > 0)
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
        <div class="border-b border-slate-100 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100">
                    @if($vehicle->type === 'truck')
                        <svg class="h-5 w-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                        </svg>
                    @else
                        <svg class="h-5 w-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-2.25-1.313M21 7.5v2.25m0-2.25l-2.25 1.313M3 7.5l2.25-1.313M3 7.5l2.25 1.313M3 7.5v2.25m9 3l2.25-1.313M12 12.75l-2.25-1.313M12 12.75V15m0 6.75l2.25-1.313M12 21.75V19.5m0 2.25l-2.25-1.313m0-16.875L12 2.25l2.25 1.313M21 14.25v2.25l-2.25 1.313m-13.5 0L3 16.5v-2.25"/>
                        </svg>
                    @endif
                </div>
                <div>
                    <a href="{{ route('vehicles.show', $vehicle) }}" class="font-semibold text-slate-900 hover:text-fleet-600">{{ $vehicle->name }}</a>
                    <p class="text-sm text-slate-500">{{ $vehicle->display_name }}</p>
                </div>
            </div>
            <a href="{{ route('rules.create', ['vehicle_id' => $vehicle->id]) }}" class="text-sm font-medium text-fleet-600 hover:text-fleet-700">
                + Add Rule
            </a>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach($vehicle->maintenanceRules as $rule)
            @php
                $status = $rule->getStatus($vehicle->current_meter);
            @endphp
            <div class="px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    @if($status['status'] === 'overdue')
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-red-100">
                            <svg class="h-4 w-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    @elseif($status['status'] === 'due_soon')
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-100">
                            <svg class="h-4 w-4 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-13a.75.75 0 00-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 000-1.5h-3.25V5z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    @else
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-fleet-100">
                            <svg class="h-4 w-4 text-fleet-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    @endif
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="font-medium text-slate-900">{{ $rule->name }}</p>
                            @if(!$rule->active)
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-500">Disabled</span>
                            @endif
                        </div>
                        <div class="flex flex-wrap gap-x-4 text-sm text-slate-500">
                            @if($rule->meter_interval)
                                <span>Every {{ number_format($rule->meter_interval) }} {{ strtolower($vehicle->meter_label) }}</span>
                            @endif
                            @if($rule->day_interval)
                                <span>Every {{ $rule->day_interval }} days</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    @if($status['status'] !== 'ok')
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $status['status'] === 'overdue' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $status['message'] }}
                        </span>
                    @endif
                    <a href="{{ route('rules.edit', $rule) }}" class="text-sm text-slate-400 hover:text-slate-600">Edit</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    @endforeach

    @if($vehicles->every(fn($v) => $v->maintenanceRules->isEmpty()))
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-12 text-center">
        <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <h3 class="mt-2 text-sm font-semibold text-slate-900">No maintenance rules</h3>
        <p class="mt-1 text-sm text-slate-500">Create rules to track preventative maintenance schedules.</p>
        <a href="{{ route('rules.create') }}" class="mt-4 inline-flex items-center rounded-md bg-fleet-600 px-3 py-2 text-sm font-semibold text-white hover:bg-fleet-500">
            Add Rule
        </a>
    </div>
    @endif
</div>
@endsection
