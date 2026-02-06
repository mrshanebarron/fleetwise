@extends('layouts.app')

@section('title', $vehicle->name)
@section('header')
<div class="flex items-center gap-3">
    <a href="{{ route('vehicles.index') }}" class="text-slate-400 hover:text-slate-600">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
        </svg>
    </a>
    {{ $vehicle->name }}
</div>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
        <div class="p-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-slate-100">
                        @if($vehicle->type === 'truck')
                            <svg class="h-8 w-8 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                            </svg>
                        @elseif($vehicle->type === 'trailer')
                            <svg class="h-8 w-8 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                            </svg>
                        @else
                            <svg class="h-8 w-8 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-2.25-1.313M21 7.5v2.25m0-2.25l-2.25 1.313M3 7.5l2.25-1.313M3 7.5l2.25 1.313M3 7.5v2.25m9 3l2.25-1.313M12 12.75l-2.25-1.313M12 12.75V15m0 6.75l2.25-1.313M12 21.75V19.5m0 2.25l-2.25-1.313m0-16.875L12 2.25l2.25 1.313M21 14.25v2.25l-2.25 1.313m-13.5 0L3 16.5v-2.25"/>
                            </svg>
                        @endif
                    </div>
                    <div>
                        <div class="flex items-center gap-3">
                            <h1 class="text-xl font-bold text-slate-900">{{ $vehicle->display_name }}</h1>
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-{{ $vehicle->status_color }}-100 text-{{ $vehicle->status_color }}-700">
                                {{ ucfirst(str_replace('_', ' ', $vehicle->status)) }}
                            </span>
                        </div>
                        <p class="text-sm text-slate-500 mt-1">{{ $vehicle->name }} &bull; {{ ucfirst(str_replace('_', ' ', $vehicle->type)) }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                        </svg>
                        Edit
                    </a>
                    <form action="{{ route('vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this vehicle? This will also delete all service records and maintenance rules.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-red-300 bg-white px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50 transition-colors">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                            </svg>
                            Delete
                        </button>
                    </form>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-6">
                <div>
                    <p class="text-sm text-slate-500">Current {{ $vehicle->meter_label }}</p>
                    <p class="text-lg font-semibold text-slate-900">{{ number_format($vehicle->current_meter) }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Branch</p>
                    <p class="text-lg font-semibold text-slate-900">{{ $vehicle->branch ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">License Plate</p>
                    <p class="text-lg font-semibold text-slate-900">{{ $vehicle->license_plate ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Total Maintenance</p>
                    <p class="text-lg font-semibold text-slate-900">${{ number_format($vehicle->total_maintenance_cost, 0) }}</p>
                </div>
            </div>

            @if($vehicle->vin || $vehicle->serial_number)
            <div class="mt-4 pt-4 border-t border-slate-100">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    @if($vehicle->vin)
                    <div>
                        <span class="text-slate-500">VIN:</span>
                        <span class="font-mono text-slate-900 ml-2">{{ $vehicle->vin }}</span>
                    </div>
                    @endif
                    @if($vehicle->serial_number)
                    <div>
                        <span class="text-slate-500">Serial:</span>
                        <span class="font-mono text-slate-900 ml-2">{{ $vehicle->serial_number }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Tabs Content -->
    <div x-data="{ tab: 'maintenance' }">
        <!-- Tab Navigation -->
        <div class="border-b border-slate-200">
            <nav class="-mb-px flex gap-x-8">
                <button @click="tab = 'maintenance'" :class="tab === 'maintenance' ? 'border-fleet-500 text-fleet-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'" class="whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors">
                    Maintenance
                    @php $alertCount = count($vehicle->upcoming_maintenance); @endphp
                    @if($alertCount > 0)
                        <span class="ml-2 inline-flex items-center rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">{{ $alertCount }}</span>
                    @endif
                </button>
                <button @click="tab = 'service'" :class="tab === 'service' ? 'border-fleet-500 text-fleet-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'" class="whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors">
                    Service History
                    <span class="ml-2 inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">{{ $vehicle->serviceRecords->count() }}</span>
                </button>
                <button @click="tab = 'meter'" :class="tab === 'meter' ? 'border-fleet-500 text-fleet-600' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'" class="whitespace-nowrap border-b-2 py-4 px-1 text-sm font-medium transition-colors">
                    Meter Readings
                </button>
            </nav>
        </div>

        <!-- Maintenance Tab -->
        <div x-show="tab === 'maintenance'" x-cloak class="mt-6 space-y-6">
            <!-- Alerts -->
            @php $alerts = $vehicle->upcoming_maintenance; @endphp
            @if(count($alerts) > 0)
            <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
                <div class="border-b border-slate-100 px-6 py-4 bg-red-50">
                    <h3 class="text-sm font-semibold text-red-800">Maintenance Alerts</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($alerts as $alert)
                    <div class="flex items-center justify-between px-6 py-4">
                        <div class="flex items-center gap-4">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full {{ $alert['status'] === 'overdue' ? 'bg-red-100' : 'bg-amber-100' }}">
                                @if($alert['status'] === 'overdue')
                                    <svg class="h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495z" clip-rule="evenodd"/>
                                    </svg>
                                @else
                                    <svg class="h-5 w-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-13a.75.75 0 00-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 000-1.5h-3.25V5z" clip-rule="evenodd"/>
                                    </svg>
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-slate-900">{{ $alert['rule']->name }}</p>
                                <p class="text-sm text-slate-500">{{ $alert['message'] }}</p>
                            </div>
                        </div>
                        <a href="{{ route('services.create', ['vehicle_id' => $vehicle->id]) }}" class="inline-flex items-center rounded-lg bg-fleet-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-fleet-500">
                            Log Service
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Maintenance Rules -->
            <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
                <div class="border-b border-slate-100 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Maintenance Schedule</h3>
                    <a href="{{ route('rules.create', ['vehicle_id' => $vehicle->id]) }}" class="text-sm font-medium text-fleet-600 hover:text-fleet-700">
                        + Add Rule
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($vehicle->maintenanceRules as $rule)
                    <div class="px-6 py-4">
                        <div class="flex items-start justify-between">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="font-medium text-slate-900">{{ $rule->name }}</p>
                                    @if(!$rule->active)
                                        <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-500">Disabled</span>
                                    @endif
                                </div>
                                <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm text-slate-500">
                                    @if($rule->meter_interval)
                                        <span>Every {{ number_format($rule->meter_interval) }} {{ strtolower($vehicle->meter_label) }}</span>
                                    @endif
                                    @if($rule->day_interval)
                                        <span>Every {{ $rule->day_interval }} days</span>
                                    @endif
                                    @if($rule->last_service_date)
                                        <span>Last: {{ $rule->last_service_date->format('M j, Y') }}</span>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('rules.edit', $rule) }}" class="text-sm text-slate-400 hover:text-slate-600">Edit</a>
                        </div>
                    </div>
                    @empty
                    <div class="px-6 py-12 text-center">
                        <p class="text-sm text-slate-500">No maintenance rules configured.</p>
                        <a href="{{ route('rules.create', ['vehicle_id' => $vehicle->id]) }}" class="mt-2 inline-flex items-center text-sm font-medium text-fleet-600 hover:text-fleet-700">
                            Add your first rule &rarr;
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Service History Tab -->
        <div x-show="tab === 'service'" x-cloak class="mt-6">
            <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
                <div class="border-b border-slate-100 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">Service Records</h3>
                    <a href="{{ route('services.create', ['vehicle_id' => $vehicle->id]) }}" class="inline-flex items-center gap-2 rounded-lg bg-fleet-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-fleet-500">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Log Service
                    </a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($vehicle->serviceRecords as $service)
                    <div class="px-6 py-4 hover:bg-slate-50">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start gap-4">
                                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-{{ $service->category_color }}-100">
                                    <svg class="h-5 w-5 text-{{ $service->category_color }}-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="font-medium text-slate-900">{{ $service->category_label }}</p>
                                        <span class="text-sm text-slate-400">&bull;</span>
                                        <span class="text-sm text-slate-500">{{ $service->service_date->format('M j, Y') }}</span>
                                    </div>
                                    <p class="text-sm text-slate-600 mt-1">{{ $service->description }}</p>
                                    <div class="mt-1 flex flex-wrap gap-x-4 text-sm text-slate-500">
                                        @if($service->vendor)
                                            <span>{{ $service->vendor }}</span>
                                        @endif
                                        @if($service->meter_at_service)
                                            <span>{{ number_format($service->meter_at_service) }} {{ strtolower($vehicle->meter_label) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-slate-900">${{ number_format($service->cost ?? 0, 2) }}</p>
                                <a href="{{ route('services.edit', $service) }}" class="text-sm text-slate-400 hover:text-slate-600">Edit</a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63"/>
                        </svg>
                        <h3 class="mt-2 text-sm font-semibold text-slate-900">No service records</h3>
                        <p class="mt-1 text-sm text-slate-500">Get started by logging a service.</p>
                        <a href="{{ route('services.create', ['vehicle_id' => $vehicle->id]) }}" class="mt-4 inline-flex items-center rounded-md bg-fleet-600 px-3 py-2 text-sm font-semibold text-white hover:bg-fleet-500">
                            Log Service
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Meter Readings Tab -->
        <div x-show="tab === 'meter'" x-cloak class="mt-6 space-y-6">
            <!-- Log New Reading Form -->
            <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 p-6">
                <h3 class="text-sm font-semibold text-slate-900 mb-4">Log {{ $vehicle->meter_label }} Reading</h3>
                <form action="{{ route('meter-readings.store') }}" method="POST" class="flex flex-wrap items-end gap-4">
                    @csrf
                    <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">
                    <div class="flex-1 min-w-[150px]">
                        <label for="reading" class="block text-sm font-medium text-slate-700 mb-1">{{ $vehicle->meter_label }}</label>
                        <input type="number" name="reading" id="reading" required min="{{ $vehicle->current_meter }}" value="{{ $vehicle->current_meter }}"
                               class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    </div>
                    <div class="w-40">
                        <label for="reading_date" class="block text-sm font-medium text-slate-700 mb-1">Date</label>
                        <input type="date" name="reading_date" id="reading_date" required value="{{ date('Y-m-d') }}"
                               class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    </div>
                    <div class="flex-1 min-w-[200px]">
                        <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">Notes (optional)</label>
                        <input type="text" name="notes" id="notes" placeholder="e.g., Weekly check"
                               class="block w-full rounded-lg border-slate-300 shadow-sm focus:border-fleet-500 focus:ring-fleet-500 text-sm">
                    </div>
                    <button type="submit" class="inline-flex items-center rounded-lg bg-fleet-600 px-4 py-2 text-sm font-semibold text-white hover:bg-fleet-500">
                        Log Reading
                    </button>
                </form>
            </div>

            <!-- Readings History -->
            <div class="bg-white rounded-xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
                <div class="border-b border-slate-100 px-6 py-4">
                    <h3 class="text-sm font-semibold text-slate-900">{{ $vehicle->meter_label }} History</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">{{ $vehicle->meter_label }}</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Notes</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                            @forelse($vehicle->meterReadings as $reading)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">{{ $reading->reading_date->format('M j, Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ number_format($reading->reading) }}</td>
                                <td class="px-6 py-4 text-sm text-slate-500">{{ $reading->notes ?? '—' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    <form action="{{ route('meter-readings.destroy', $reading) }}" method="POST" class="inline" onsubmit="return confirm('Delete this reading?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-400 hover:text-red-600">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-slate-500">
                                    No meter readings logged yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
