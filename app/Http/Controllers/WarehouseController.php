<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    // Mocked persistent warehouses array or DB integration for CFS & bonded hubs
    protected static array $warehouses = [
        [
            'id' => 1,
            'code' => 'WH-JKT-01',
            'name' => 'Tanjung Priok Bonded Logistics Center (PLB)',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'capacity_sqm' => 45000,
            'utilization_rate' => 78,
            'temp_controlled' => true,
            'security_level' => 'Tier 4 High Security',
            'status' => 'OPERATIONAL',
        ],
        [
            'id' => 2,
            'code' => 'WH-SIN-02',
            'name' => 'Singapore Changi Air & Sea CFS Hub',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'capacity_sqm' => 62000,
            'utilization_rate' => 84,
            'temp_controlled' => true,
            'security_level' => 'C-TPAT / AEO Certified',
            'status' => 'OPERATIONAL',
        ],
        [
            'id' => 3,
            'code' => 'WH-RTM-03',
            'name' => 'Rotterdam Gateway Distripark West',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'capacity_sqm' => 85000,
            'utilization_rate' => 69,
            'temp_controlled' => true,
            'security_level' => 'AEO Full Compliance',
            'status' => 'OPERATIONAL',
        ],
        [
            'id' => 4,
            'code' => 'WH-LAX-04',
            'name' => 'Los Angeles Marine Terminal CFS Depot',
            'city' => 'Los Angeles',
            'country' => 'United States',
            'capacity_sqm' => 95000,
            'utilization_rate' => 91,
            'temp_controlled' => false,
            'security_level' => 'C-TPAT Tier 3',
            'status' => 'OPERATIONAL',
        ],
        [
            'id' => 5,
            'code' => 'WH-SYD-05',
            'name' => 'Sydney Port Botany Biosecurity CFS',
            'city' => 'Sydney',
            'country' => 'Australia',
            'capacity_sqm' => 38000,
            'utilization_rate' => 62,
            'temp_controlled' => true,
            'security_level' => 'Department of Agriculture Quarantine',
            'status' => 'OPERATIONAL',
        ],
        [
            'id' => 6,
            'code' => 'WH-HAM-06',
            'name' => 'Hamburg Altenwerder Container Freight Station',
            'city' => 'Hamburg',
            'country' => 'Germany',
            'capacity_sqm' => 54000,
            'utilization_rate' => 74,
            'temp_controlled' => true,
            'security_level' => 'TAPA EMEA Class A',
            'status' => 'OPERATIONAL',
        ],
    ];

    public function index(): View
    {
        $warehouses = self::$warehouses;
        $totalCapacity = array_sum(array_column($warehouses, 'capacity_sqm'));
        $avgUtilization = round(array_sum(array_column($warehouses, 'utilization_rate')) / count($warehouses), 1);

        return view('warehouses.index', compact('warehouses', 'totalCapacity', 'avgUtilization'));
    }
}
