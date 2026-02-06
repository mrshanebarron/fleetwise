<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\ServiceRecord;
use App\Models\MaintenanceRule;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with(['maintenanceRules', 'serviceRecords'])->get();

        // Calculate stats
        $stats = [
            'total_vehicles' => $vehicles->count(),
            'active_vehicles' => $vehicles->where('status', 'active')->count(),
            'in_repair' => $vehicles->where('status', 'in_repair')->count(),
            'total_maintenance_cost' => ServiceRecord::sum('cost'),
        ];

        // Get all maintenance alerts
        $alerts = [];
        foreach ($vehicles as $vehicle) {
            foreach ($vehicle->upcoming_maintenance as $item) {
                $alerts[] = [
                    'vehicle' => $vehicle,
                    'rule' => $item['rule'],
                    'status' => $item['status'],
                    'message' => $item['message'],
                ];
            }
        }

        // Sort alerts: overdue first, then due_soon
        usort($alerts, function ($a, $b) {
            if ($a['status'] === 'overdue' && $b['status'] !== 'overdue') return -1;
            if ($a['status'] !== 'overdue' && $b['status'] === 'overdue') return 1;
            return 0;
        });

        // Recent service records
        $recentServices = ServiceRecord::with('vehicle')
            ->orderBy('service_date', 'desc')
            ->limit(5)
            ->get();

        // Group vehicles by type for quick stats
        $byType = $vehicles->groupBy('type')->map->count();

        return view('dashboard', compact('stats', 'alerts', 'recentServices', 'vehicles', 'byType'));
    }
}
