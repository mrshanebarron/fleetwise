<?php

namespace App\Http\Controllers;

use App\Models\ServiceRecord;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('serviceRecords')->get();

        // Calculate totals by vehicle
        $costByVehicle = $vehicles->map(function ($vehicle) {
            return [
                'vehicle' => $vehicle,
                'total_cost' => $vehicle->serviceRecords->sum('cost'),
                'service_count' => $vehicle->serviceRecords->count(),
            ];
        })->sortByDesc('total_cost');

        // Calculate totals by category
        $costByCategory = ServiceRecord::selectRaw('category, SUM(cost) as total, COUNT(*) as count')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        // Monthly costs for the past 12 months
        $monthlyCosts = ServiceRecord::selectRaw("strftime('%Y-%m', service_date) as month, SUM(cost) as total")
            ->where('service_date', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('reports.index', compact('costByVehicle', 'costByCategory', 'monthlyCosts'));
    }

    public function exportCsv(Request $request)
    {
        $query = ServiceRecord::with('vehicle');

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('service_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('service_date', '<=', $request->to_date);
        }

        $services = $query->orderBy('service_date', 'desc')->get();

        $response = new StreamedResponse(function () use ($services) {
            $handle = fopen('php://output', 'w');

            // Header row
            fputcsv($handle, [
                'Date',
                'Vehicle',
                'Category',
                'Description',
                'Vendor',
                'Cost',
                'Meter at Service',
            ]);

            // Data rows
            foreach ($services as $service) {
                fputcsv($handle, [
                    $service->service_date->format('Y-m-d'),
                    $service->vehicle->display_name,
                    $service->category_label,
                    $service->description,
                    $service->vendor ?? '',
                    number_format($service->cost ?? 0, 2),
                    $service->meter_at_service ?? '',
                ]);
            }

            fclose($handle);
        });

        $filename = 'fleet-maintenance-' . now()->format('Y-m-d') . '.csv';

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', "attachment; filename=\"{$filename}\"");

        return $response;
    }

    public function exportVehiclesCsv()
    {
        $vehicles = Vehicle::with(['serviceRecords', 'maintenanceRules'])->get();

        $response = new StreamedResponse(function () use ($vehicles) {
            $handle = fopen('php://output', 'w');

            // Header row
            fputcsv($handle, [
                'Name',
                'Type',
                'Year',
                'Make',
                'Model',
                'VIN',
                'License Plate',
                'Branch',
                'Status',
                'Current Meter',
                'Meter Type',
                'Total Maintenance Cost',
                'Service Count',
            ]);

            // Data rows
            foreach ($vehicles as $vehicle) {
                fputcsv($handle, [
                    $vehicle->name,
                    ucfirst(str_replace('_', ' ', $vehicle->type)),
                    $vehicle->year ?? '',
                    $vehicle->make ?? '',
                    $vehicle->model ?? '',
                    $vehicle->vin ?? '',
                    $vehicle->license_plate ?? '',
                    $vehicle->branch ?? '',
                    ucfirst(str_replace('_', ' ', $vehicle->status)),
                    $vehicle->current_meter,
                    ucfirst($vehicle->meter_type),
                    number_format($vehicle->serviceRecords->sum('cost'), 2),
                    $vehicle->serviceRecords->count(),
                ]);
            }

            fclose($handle);
        });

        $filename = 'fleet-vehicles-' . now()->format('Y-m-d') . '.csv';

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', "attachment; filename=\"{$filename}\"");

        return $response;
    }
}
