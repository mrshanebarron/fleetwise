<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\MeterReading;
use App\Models\ServiceRecord;
use App\Models\MaintenanceRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Mike Rodriguez',
            'email' => 'mike@greenscapepro.com',
            'password' => Hash::make('password'),
        ]);

        // Create realistic fleet for a landscaping/snow company
        $this->createFleet();
    }

    protected function createFleet(): void
    {
        // Work Trucks - the backbone of the operation
        $truck1 = $this->createTruck('Truck 1', 2022, 'Ford', 'F-250 Super Duty', 'ABC-1234', 47850, 'Main Yard');
        $truck2 = $this->createTruck('Truck 2', 2021, 'Ford', 'F-150 XLT', 'DEF-5678', 62340, 'Main Yard');
        $truck3 = $this->createTruck('Truck 3', 2023, 'Chevrolet', 'Silverado 2500HD', 'GHI-9012', 28900, 'North Branch');
        $truck4 = $this->createTruck('Truck 4', 2020, 'Ram', '2500 Tradesman', 'JKL-3456', 89200, 'Main Yard');
        $truck5 = $this->createTruck('Truck 5', 2019, 'Ford', 'F-350 DRW', 'MNO-7890', 112500, 'South Branch', 'in_repair');

        // Equipment - tracked by hours
        $skid1 = $this->createEquipment('Skid Steer A', 2021, 'Bobcat', 'S650', 'BOB-S650-2021', 1850, 'Main Yard');
        $skid2 = $this->createEquipment('Skid Steer B', 2020, 'Caterpillar', '262D3', 'CAT-262-2020', 2340, 'North Branch');
        $mower1 = $this->createEquipment('Zero Turn 1', 2022, 'John Deere', 'Z950M', 'JD-Z950-2022', 890, 'Main Yard');
        $mower2 = $this->createEquipment('Zero Turn 2', 2023, 'Exmark', 'Lazer Z', 'EX-LZ-2023', 420, 'South Branch');
        $loader = $this->createEquipment('Wheel Loader', 2019, 'Kubota', 'R630', 'KUB-R630-2019', 3200, 'Main Yard');

        // Trailers - no meter, but still tracked
        $trailer1 = $this->createTrailer('Landscape Trailer 1', 2021, 'PJ', '83x20 Equipment', 'TRL-001');
        $trailer2 = $this->createTrailer('Landscape Trailer 2', 2022, 'Big Tex', '14LP-16', 'TRL-002');
        $trailer3 = $this->createTrailer('Dump Trailer', 2020, 'Load Trail', 'DT8314', 'TRL-003');
        $trailer4 = $this->createTrailer('Enclosed Trailer', 2023, 'Cargo Mate', '8.5x24', 'TRL-004', 'North Branch');

        // Add maintenance rules to trucks
        foreach ([$truck1, $truck2, $truck3, $truck4, $truck5] as $truck) {
            $this->addTruckMaintenanceRules($truck);
        }

        // Add maintenance rules to equipment
        foreach ([$skid1, $skid2, $mower1, $mower2, $loader] as $equipment) {
            $this->addEquipmentMaintenanceRules($equipment);
        }

        // Add inspection rules to trailers
        foreach ([$trailer1, $trailer2, $trailer3, $trailer4] as $trailer) {
            $this->addTrailerMaintenanceRules($trailer);
        }

        // Create service history and meter readings
        $this->createServiceHistory($truck1, 47850, 'odometer');
        $this->createServiceHistory($truck2, 62340, 'odometer');
        $this->createServiceHistory($truck3, 28900, 'odometer');
        $this->createServiceHistory($truck4, 89200, 'odometer');
        $this->createServiceHistory($truck5, 112500, 'odometer');

        $this->createServiceHistory($skid1, 1850, 'hours');
        $this->createServiceHistory($skid2, 2340, 'hours');
        $this->createServiceHistory($mower1, 890, 'hours');
        $this->createServiceHistory($loader, 3200, 'hours');
    }

    protected function createTruck(string $name, int $year, string $make, string $model, string $plate, int $miles, string $branch, string $status = 'active'): Vehicle
    {
        return Vehicle::create([
            'name' => $name,
            'type' => 'truck',
            'year' => $year,
            'make' => $make,
            'model' => $model,
            'license_plate' => $plate,
            'vin' => $this->generateVin(),
            'branch' => $branch,
            'status' => $status,
            'meter_type' => 'odometer',
            'current_meter' => $miles,
        ]);
    }

    protected function createEquipment(string $name, int $year, string $make, string $model, string $serial, int $hours, string $branch): Vehicle
    {
        return Vehicle::create([
            'name' => $name,
            'type' => str_contains(strtolower($name), 'skid') ? 'skid_steer' : (str_contains(strtolower($name), 'mower') || str_contains(strtolower($name), 'zero') ? 'mower' : 'loader'),
            'year' => $year,
            'make' => $make,
            'model' => $model,
            'serial_number' => $serial,
            'branch' => $branch,
            'status' => 'active',
            'meter_type' => 'hours',
            'current_meter' => $hours,
        ]);
    }

    protected function createTrailer(string $name, int $year, string $make, string $model, string $plate, string $branch = 'Main Yard'): Vehicle
    {
        return Vehicle::create([
            'name' => $name,
            'type' => 'trailer',
            'year' => $year,
            'make' => $make,
            'model' => $model,
            'license_plate' => $plate,
            'vin' => $this->generateVin(),
            'branch' => $branch,
            'status' => 'active',
            'meter_type' => 'odometer',
            'current_meter' => 0,
        ]);
    }

    protected function addTruckMaintenanceRules(Vehicle $truck): void
    {
        $baseOilMiles = $truck->current_meter - rand(2000, 4500);
        $baseInspectionDate = Carbon::now()->subDays(rand(200, 330));

        MaintenanceRule::create([
            'vehicle_id' => $truck->id,
            'name' => 'Oil Change',
            'category' => 'oil_change',
            'meter_interval' => 5000,
            'day_interval' => 90,
            'last_meter' => max(0, $baseOilMiles),
            'last_service_date' => Carbon::now()->subDays(rand(60, 100)),
        ]);

        MaintenanceRule::create([
            'vehicle_id' => $truck->id,
            'name' => 'Tire Rotation',
            'category' => 'tires',
            'meter_interval' => 7500,
            'last_meter' => max(0, $truck->current_meter - rand(5000, 7000)),
            'last_service_date' => Carbon::now()->subDays(rand(90, 150)),
        ]);

        MaintenanceRule::create([
            'vehicle_id' => $truck->id,
            'name' => 'Brake Inspection',
            'category' => 'brakes',
            'meter_interval' => 15000,
            'last_meter' => max(0, $truck->current_meter - rand(8000, 14000)),
            'last_service_date' => Carbon::now()->subDays(rand(120, 200)),
        ]);

        MaintenanceRule::create([
            'vehicle_id' => $truck->id,
            'name' => 'State Inspection',
            'category' => 'inspection',
            'day_interval' => 365,
            'last_service_date' => $baseInspectionDate,
        ]);

        MaintenanceRule::create([
            'vehicle_id' => $truck->id,
            'name' => 'Transmission Service',
            'category' => 'transmission',
            'meter_interval' => 30000,
            'last_meter' => max(0, $truck->current_meter - rand(15000, 28000)),
        ]);
    }

    protected function addEquipmentMaintenanceRules(Vehicle $equipment): void
    {
        $interval = str_contains(strtolower($equipment->type), 'mower') ? 50 : 250;

        MaintenanceRule::create([
            'vehicle_id' => $equipment->id,
            'name' => 'Engine Oil Change',
            'category' => 'oil_change',
            'meter_interval' => $interval,
            'last_meter' => max(0, $equipment->current_meter - rand(20, $interval - 10)),
            'last_service_date' => Carbon::now()->subDays(rand(14, 45)),
        ]);

        MaintenanceRule::create([
            'vehicle_id' => $equipment->id,
            'name' => 'Hydraulic Fluid Check',
            'category' => 'fluids',
            'meter_interval' => $interval * 2,
            'last_meter' => max(0, $equipment->current_meter - rand($interval, $interval * 2 - 50)),
        ]);

        MaintenanceRule::create([
            'vehicle_id' => $equipment->id,
            'name' => 'Air Filter',
            'category' => 'filters',
            'meter_interval' => $interval * 4,
            'last_meter' => max(0, $equipment->current_meter - rand($interval * 2, $interval * 4 - 100)),
        ]);

        MaintenanceRule::create([
            'vehicle_id' => $equipment->id,
            'name' => 'Annual Service',
            'category' => 'inspection',
            'day_interval' => 365,
            'last_service_date' => Carbon::now()->subDays(rand(200, 350)),
        ]);
    }

    protected function addTrailerMaintenanceRules(Vehicle $trailer): void
    {
        MaintenanceRule::create([
            'vehicle_id' => $trailer->id,
            'name' => 'Tire Inspection',
            'category' => 'tires',
            'day_interval' => 90,
            'last_service_date' => Carbon::now()->subDays(rand(30, 85)),
        ]);

        MaintenanceRule::create([
            'vehicle_id' => $trailer->id,
            'name' => 'Brake Check',
            'category' => 'brakes',
            'day_interval' => 180,
            'last_service_date' => Carbon::now()->subDays(rand(90, 170)),
        ]);

        MaintenanceRule::create([
            'vehicle_id' => $trailer->id,
            'name' => 'Annual Inspection',
            'category' => 'inspection',
            'day_interval' => 365,
            'last_service_date' => Carbon::now()->subDays(rand(200, 350)),
        ]);
    }

    protected function createServiceHistory(Vehicle $vehicle, int $currentMeter, string $type): void
    {
        $isHours = $type === 'hours';
        $vendors = ['Johnson Auto', 'Quick Lube Plus', 'Fleet Services Inc', 'Main Street Garage', 'Equipment Depot'];

        // Create 4-8 historical service records
        $numRecords = rand(4, 8);
        $meter = $currentMeter;

        for ($i = 0; $i < $numRecords; $i++) {
            $daysAgo = ($i + 1) * rand(30, 60);
            $meterAtService = $isHours
                ? max(0, $meter - ($i + 1) * rand(100, 300))
                : max(0, $meter - ($i + 1) * rand(3000, 6000));

            $category = $this->randomCategory($isHours);
            $cost = $this->randomCost($category);

            ServiceRecord::create([
                'vehicle_id' => $vehicle->id,
                'service_date' => Carbon::now()->subDays($daysAgo),
                'category' => $category,
                'vendor' => $vendors[array_rand($vendors)],
                'cost' => $cost,
                'description' => $this->generateDescription($category, $vehicle),
                'meter_at_service' => $meterAtService,
            ]);

            // Create a meter reading for each service
            MeterReading::create([
                'vehicle_id' => $vehicle->id,
                'reading' => $meterAtService,
                'reading_date' => Carbon::now()->subDays($daysAgo),
            ]);
        }

        // Create current meter reading
        MeterReading::create([
            'vehicle_id' => $vehicle->id,
            'reading' => $currentMeter,
            'reading_date' => Carbon::now()->subDays(rand(1, 5)),
        ]);
    }

    protected function randomCategory(bool $isHours): string
    {
        $categories = $isHours
            ? ['oil_change', 'filters', 'fluids', 'inspection', 'repair']
            : ['oil_change', 'tires', 'brakes', 'inspection', 'filters', 'fluids', 'repair'];

        return $categories[array_rand($categories)];
    }

    protected function randomCost(string $category): float
    {
        return match($category) {
            'oil_change' => rand(45, 120),
            'tires' => rand(400, 1200),
            'brakes' => rand(200, 600),
            'inspection' => rand(35, 85),
            'transmission' => rand(150, 400),
            'filters' => rand(25, 75),
            'fluids' => rand(30, 100),
            'electrical' => rand(75, 300),
            'repair' => rand(100, 800),
            default => rand(50, 200),
        };
    }

    protected function generateDescription(string $category, Vehicle $vehicle): string
    {
        $descriptions = [
            'oil_change' => [
                'Full synthetic oil change and filter replacement',
                'Oil and filter change, topped off fluids',
                'Synthetic blend oil change, checked all fluid levels',
            ],
            'tires' => [
                'Rotated tires, checked pressure and tread depth',
                'Replaced front tires, balanced and aligned',
                'Four new tires installed with alignment',
                'Tire rotation and balance',
            ],
            'brakes' => [
                'Brake pad inspection, rotors within spec',
                'Replaced front brake pads',
                'Full brake service - pads and rotors',
                'Brake fluid flush and pad inspection',
            ],
            'inspection' => [
                'Annual state inspection - passed',
                'Safety inspection completed',
                'Full multi-point inspection',
                'Seasonal inspection and checkup',
            ],
            'filters' => [
                'Replaced air filter and cabin filter',
                'Engine air filter replacement',
                'Fuel filter replacement',
            ],
            'fluids' => [
                'Coolant flush and fill',
                'Power steering fluid service',
                'Hydraulic fluid change',
                'Topped off all fluids, checked for leaks',
            ],
            'repair' => [
                'Replaced serpentine belt',
                'Fixed coolant leak at water pump',
                'Repaired trailer wiring harness',
                'Replaced battery and cleaned terminals',
            ],
        ];

        $options = $descriptions[$category] ?? ['General maintenance service'];
        return $options[array_rand($options)];
    }

    protected function generateVin(): string
    {
        $chars = 'ABCDEFGHJKLMNPRSTUVWXYZ0123456789';
        $vin = '';
        for ($i = 0; $i < 17; $i++) {
            $vin .= $chars[rand(0, strlen($chars) - 1)];
        }
        return $vin;
    }
}
