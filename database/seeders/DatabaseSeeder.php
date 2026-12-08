<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Notification;
use App\Models\ScenarioConfig;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. SEED TRADE CORRIDORS (SEA-EUR, ASIA-NAM, SEA-AUS)
        $scenarioA = ScenarioConfig::updateOrCreate(
            ['scenario_key' => 'SCENARIO_A'],
            [
                'name' => 'Southeast Asia to Europe Corridor',
                'route_code' => 'SEA-EUR',
                'route_description' => 'Maritime corridor connecting Southeast Asian hubs to North-Western European ports via Suez Canal.',
                'delay_threshold_hours' => 12,
                'primary_exception' => ShipmentException::TYPE_CUSTOMS_HOLD,
                'target_kpi' => 'On-Time Delivery Rate',
                'description' => 'Standard 12-hour threshold. Focus on European customs clearance and maritime choke-points.',
                'is_active' => true,
            ]
        );

        $scenarioB = ScenarioConfig::updateOrCreate(
            ['scenario_key' => 'SCENARIO_B'],
            [
                'name' => 'Asia to North America Trans-Pacific',
                'route_code' => 'ASIA-NAM',
                'route_description' => 'Trans-Pacific shipping corridor connecting Asian industrial centers to West Coast US ports.',
                'delay_threshold_hours' => 18,
                'primary_exception' => ShipmentException::TYPE_WEATHER_DELAY,
                'target_kpi' => 'Average Delay Duration',
                'description' => '18-hour threshold. Monitoring Pacific weather fronts and seasonal navigation safety.',
                'is_active' => true,
            ]
        );

        $scenarioC = ScenarioConfig::updateOrCreate(
            ['scenario_key' => 'SCENARIO_C'],
            [
                'name' => 'Southeast Asia to Australia Corridor',
                'route_code' => 'SEA-AUS',
                'route_description' => 'Southern maritime route serving Australasia biosecurity & customs regimes.',
                'delay_threshold_hours' => 24,
                'primary_exception' => ShipmentException::TYPE_DOCUMENTATION_ISSUE,
                'target_kpi' => 'Exception Resolution Time',
                'description' => '24-hour threshold. Dedicated to quarantine declarations and import compliance.',
                'is_active' => true,
            ]
        );

        // 2. SEED CARRIERS
        $carriers = [
            [
                'code' => 'MAERSK',
                'name' => 'A.P. Moller - Maersk',
                'mode' => 'OCEAN',
                'contact_email' => 'support@maersk.com',
                'contact_phone' => '+45 3363 3363',
                'tracking_url_template' => 'https://www.maersk.com/tracking/{tracking_number}',
                'is_active' => true,
            ],
            [
                'code' => 'DHL',
                'name' => 'DHL Global Forwarding (Ocean Freight)',
                'mode' => 'OCEAN',
                'contact_email' => 'cs@dhl.com',
                'contact_phone' => '+49 228 1820',
                'tracking_url_template' => 'https://www.dhl.com/global-en/home/tracking.html?tracking-id={tracking_number}',
                'is_active' => true,
            ],
            [
                'code' => 'ONE',
                'name' => 'Ocean Network Express',
                'mode' => 'OCEAN',
                'contact_email' => 'support@one-line.com',
                'contact_phone' => '+65 6890 1800',
                'tracking_url_template' => 'https://ecomm.one-line.com/one-ecom/manage-shipment/cargo-tracking?ref={tracking_number}',
                'is_active' => true,
            ],
            [
                'code' => 'MSC',
                'name' => 'Mediterranean Shipping Company',
                'mode' => 'OCEAN',
                'contact_email' => 'info@msc.com',
                'contact_phone' => '+41 22 703 8888',
                'tracking_url_template' => 'https://www.msc.com/track-a-shipment?number={tracking_number}',
                'is_active' => true,
            ],
            [
                'code' => 'CMA-CGM',
                'name' => 'CMA CGM Group',
                'mode' => 'OCEAN',
                'contact_email' => 'support@cma-cgm.com',
                'contact_phone' => '+33 4 88 91 90 00',
                'tracking_url_template' => 'https://www.cma-cgm.com/ebusiness/tracking/search?Reference={tracking_number}',
                'is_active' => true,
            ],
            [
                'code' => 'EVERGREEN',
                'name' => 'Evergreen Marine Corp.',
                'mode' => 'OCEAN',
                'contact_email' => 'cs@evergreen-marine.com',
                'contact_phone' => '+886 2 2505 7766',
                'tracking_url_template' => 'https://ct.shipmentlink.com/servlet/TDB1_CargoTracking.do?BL_NO={tracking_number}',
                'is_active' => true,
            ]
        ];

        foreach ($carriers as $c) {
            Carrier::updateOrCreate(['code' => $c['code']], $c);
        }

        // 3. SEED LOCATIONS
        $locations = [
            ['code' => 'IDTPP', 'name' => 'Port of Tanjung Priok', 'city' => 'Jakarta', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -6.1023, 'longitude' => 106.8833, 'timezone' => 'Asia/Jakarta'],
            ['code' => 'IDSUB', 'name' => 'Port of Tanjung Perak', 'city' => 'Surabaya', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -7.1983, 'longitude' => 112.7333, 'timezone' => 'Asia/Jakarta'],
            ['code' => 'IDBLW', 'name' => 'Port of Belawan', 'city' => 'Medan', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => 3.7844, 'longitude' => 98.6833, 'timezone' => 'Asia/Jakarta'],
            ['code' => 'IDMAK', 'name' => 'Port of Makassar (Soekarno-Hatta)', 'city' => 'Makassar', 'country_code' => 'ID', 'country_name' => 'Indonesia', 'latitude' => -5.1200, 'longitude' => 119.4100, 'timezone' => 'Asia/Makassar'],
            ['code' => 'SGSIN', 'name' => 'Port of Singapore', 'city' => 'Singapore', 'country_code' => 'SG', 'country_name' => 'Singapore', 'latitude' => 1.2644, 'longitude' => 103.8222, 'timezone' => 'Asia/Singapore'],
            ['code' => 'MYPKG', 'name' => 'Port Klang', 'city' => 'Kuala Lumpur', 'country_code' => 'MY', 'country_name' => 'Malaysia', 'latitude' => 2.9999, 'longitude' => 101.3928, 'timezone' => 'Asia/Kuala_Lumpur'],
            ['code' => 'MYTPP', 'name' => 'Port of Tanjung Pelepas', 'city' => 'Johor', 'country_code' => 'MY', 'country_name' => 'Malaysia', 'latitude' => 1.3653, 'longitude' => 103.5489, 'timezone' => 'Asia/Kuala_Lumpur'],
            ['code' => 'PHMNL', 'name' => 'Manila South Harbor', 'city' => 'Manila', 'country_code' => 'PH', 'country_name' => 'Philippines', 'latitude' => 14.5833, 'longitude' => 120.9667, 'timezone' => 'Asia/Manila'],
            ['code' => 'NLRTM', 'name' => 'Port of Rotterdam', 'city' => 'Rotterdam', 'country_code' => 'NL', 'country_name' => 'Netherlands', 'latitude' => 51.9547, 'longitude' => 4.1486, 'timezone' => 'Europe/Amsterdam'],
            ['code' => 'USLAX', 'name' => 'Port of Los Angeles', 'city' => 'Los Angeles', 'country_code' => 'US', 'country_name' => 'United States', 'latitude' => 33.7432, 'longitude' => -118.2673, 'timezone' => 'America/Los_Angeles'],
            ['code' => 'AUSYD', 'name' => 'Port Botany (Sydney)', 'city' => 'Sydney', 'country_code' => 'AU', 'country_name' => 'Australia', 'latitude' => -33.9734, 'longitude' => 151.2069, 'timezone' => 'Australia/Sydney'],
            ['code' => 'DEHAM', 'name' => 'Port of Hamburg', 'city' => 'Hamburg', 'country_code' => 'DE', 'country_name' => 'Germany', 'latitude' => 53.5323, 'longitude' => 9.9723, 'timezone' => 'Europe/Berlin'],
        ];

        foreach ($locations as $loc) {
            Location::updateOrCreate(['code' => $loc['code']], $loc);
        }

        // 4. SEED USERS
        $admin = User::updateOrCreate(
            ['email' => 'admin@cargotrace.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('CargoTrack#2026!'),
                'role' => 'admin',
                'phone' => '+62 811 0000 001',
                'company_name' => 'CargoTrace HQ Global',
            ]
        );

        $operator = User::updateOrCreate(
            ['email' => 'operator@cargotrace.com'],
            [
                'name' => 'Aditya Pratama (Logistics Operator)',
                'password' => Hash::make('CargoTrack#2026!'),
                'role' => 'operator',
                'phone' => '+62 812 0000 002',
                'company_name' => 'Pacific Freight Logistics',
            ]
        );

        $customer1 = User::updateOrCreate(
            ['email' => 'budi@globalindotech.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('CargoTrack#2026!'),
                'role' => 'customer',
                'phone' => '+62 813 0000 003',
                'company_name' => 'PT Global Indo Tech',
            ]
        );

        $customer2 = User::updateOrCreate(
            ['email' => 'sarah@pacifictrades.com'],
            [
                'name' => 'Sarah Jenkins',
                'password' => Hash::make('CargoTrack#2026!'),
                'role' => 'customer',
                'phone' => '+61 400 000 004',
                'company_name' => 'Pacific Trades Australasia Pty',
            ]
        );

        // 5. SEED 21 CONSIGNMENTS MATCHING REFERENCE (18 In Transit, 3 Delivered, 3 Delayed, 4 Exceptions)
        $cMaersk = Carrier::where('code', 'MAERSK')->first();
        $cDhl = Carrier::where('code', 'DHL')->first();
        $cOne = Carrier::where('code', 'ONE')->first();
        $cMsc = Carrier::where('code', 'MSC')->first();
        $cCma = Carrier::where('code', 'CMA-CGM')->first();
        $cEvergreen = Carrier::where('code', 'EVERGREEN')->first();

        $locJkt = Location::where('code', 'IDTPP')->first();
        $locSub = Location::where('code', 'IDSUB')->first();
        $locMed = Location::where('code', 'IDBLW')->first();
        $locMak = Location::where('code', 'IDMAK')->first();
        $locSin = Location::where('code', 'SGSIN')->first();
        $locPkg = Location::where('code', 'MYPKG')->first();
        $locMnl = Location::where('code', 'PHMNL')->first();
        $locRtm = Location::where('code', 'NLRTM')->first();
        $locLax = Location::where('code', 'USLAX')->first();
        $locSyd = Location::where('code', 'AUSYD')->first();
        $locHam = Location::where('code', 'DEHAM')->first();

        $now = Carbon::now();

        // 21 Consignments Definitions with Realistic Sea Positions
        $shipmentsDefinitions = [
            // 1. IN TRANSIT - Delayed (Customs Hold) - Strait of Malacca
            [
                'number' => 'CT-2026-0001', 'carrier' => $cMaersk, 'orig' => $locJkt, 'dest' => $locRtm, 'sc' => $scenarioA,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Industrial Precision Sensors & Electronics',
                'weight' => 8450, 'volume' => 28.5, 'delayed' => true, 'delay_h' => 16, 'sev' => 'MEDIUM',
                'pos_lat' => 2.85, 'pos_lng' => 101.15, 'pos_loc' => 'Strait of Malacca (Northbound Lane)'
            ],
            // 2. IN TRANSIT - Delayed (Weather Delay) - South China Sea
            [
                'number' => 'CT-2026-0002', 'carrier' => $cOne, 'orig' => $locSin, 'dest' => $locLax, 'sc' => $scenarioB,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Consumer Computer Hardware & 4K Displays',
                'weight' => 14200, 'volume' => 54.0, 'delayed' => true, 'delay_h' => 26, 'sev' => 'HIGH',
                'pos_lat' => 7.20, 'pos_lng' => 109.80, 'pos_loc' => 'South China Sea Maritime Corridor'
            ],
            // 3. DELIVERED - Completed on schedule
            [
                'number' => 'CT-2026-0003', 'carrier' => $cDhl, 'orig' => $locJkt, 'dest' => $locSyd, 'sc' => $scenarioC,
                'status' => Shipment::STATUS_DELIVERED, 'cargo' => 'Specialty Coffee Beans & Agricultural Produce',
                'weight' => 19500, 'volume' => 45.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => -33.9734, 'pos_lng' => 151.2069, 'pos_loc' => 'Port Botany Delivery Terminal'
            ],
            // 4. IN TRANSIT - Delayed (Port Congestion) - Java Sea
            [
                'number' => 'CT-2026-0004', 'carrier' => $cMsc, 'orig' => $locSub, 'dest' => $locRtm, 'sc' => $scenarioA,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Refined Vegetable Oils & Bio-Lubricants',
                'weight' => 22400, 'volume' => 48.0, 'delayed' => true, 'delay_h' => 14, 'sev' => 'MEDIUM',
                'pos_lat' => -5.45, 'pos_lng' => 108.80, 'pos_loc' => 'Java Sea Western Anchorage'
            ],
            // 5. IN TRANSIT - Exception (Documentation Issue) - Singapore Strait
            [
                'number' => 'CT-2026-0005', 'carrier' => $cMaersk, 'orig' => $locSin, 'dest' => $locHam, 'sc' => $scenarioA,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Medical Cold-Chain Pharmaceuticals',
                'weight' => 3800, 'volume' => 14.2, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => 1.28, 'pos_lng' => 103.88, 'pos_loc' => 'Singapore Strait Transit Checkpoint'
            ],
            // 6. IN TRANSIT - Karimata Strait
            [
                'number' => 'CT-2026-0006', 'carrier' => $cOne, 'orig' => $locJkt, 'dest' => $locSin, 'sc' => $scenarioA,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Fabricated Automotive Stampings',
                'weight' => 11200, 'volume' => 32.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => -1.80, 'pos_lng' => 107.50, 'pos_loc' => 'Karimata Strait Feeder Track'
            ],
            // 7. IN TRANSIT - Makassar Strait
            [
                'number' => 'CT-2026-0007', 'carrier' => $cDhl, 'orig' => $locMak, 'dest' => $locSin, 'sc' => $scenarioC,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Nickel Matte & Smelted Mineral Ingots',
                'weight' => 24000, 'volume' => 22.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => -2.30, 'pos_lng' => 118.40, 'pos_loc' => 'Makassar Strait Central Passage'
            ],
            // 8. IN TRANSIT - Celebes Sea / Sulu Sea
            [
                'number' => 'CT-2026-0008', 'carrier' => $cMaersk, 'orig' => $locMnl, 'dest' => $locSin, 'sc' => $scenarioB,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Telecommunications Fiber Repeater Cores',
                'weight' => 4500, 'volume' => 16.5, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => 8.10, 'pos_lng' => 121.50, 'pos_loc' => 'Sulu Sea Western Channel'
            ],
            // 9. IN TRANSIT - Express Container Vessel (Singapore Strait)
            [
                'number' => 'CT-2026-0009', 'carrier' => $cCma, 'orig' => $locSin, 'dest' => $locHam, 'sc' => $scenarioA,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Precision Marine Navigation & Control Modules',
                'weight' => 4250, 'volume' => 14.8, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => 1.26, 'pos_lng' => 104.05, 'pos_loc' => 'Singapore Strait Eastbound Vessel Lane'
            ],
            // 10. IN TRANSIT - Sunda Strait (Matches friend screenshot reference)
            [
                'number' => 'CT-2026-0010', 'carrier' => $cOne, 'orig' => $locJkt, 'dest' => $locSyd, 'sc' => $scenarioC,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Textile Garments & Renewable Fibers',
                'weight' => 16800, 'volume' => 62.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => -5.92, 'pos_lng' => 105.95, 'pos_loc' => 'Sunda Strait Outbound Passage'
            ],
            // 11. IN TRANSIT - North Malacca
            [
                'number' => 'CT-2026-0011', 'carrier' => $cMsc, 'orig' => $locMed, 'dest' => $locPkg, 'sc' => $scenarioA,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Natural Rubber Bales RSS-3',
                'weight' => 18500, 'volume' => 38.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => 3.95, 'pos_lng' => 99.85, 'pos_loc' => 'Northern Malacca Coastal Sea'
            ],
            // 12. IN TRANSIT - Natuna Sea
            [
                'number' => 'CT-2026-0012', 'carrier' => $cMaersk, 'orig' => $locPkg, 'dest' => $locLax, 'sc' => $scenarioB,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Solar Photovoltaic Inverters',
                'weight' => 9800, 'volume' => 34.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => 4.15, 'pos_lng' => 108.20, 'pos_loc' => 'Natuna Sea International Route'
            ],
            // 13. IN TRANSIT - Java Sea Eastern
            [
                'number' => 'CT-2026-0013', 'carrier' => $cDhl, 'orig' => $locSub, 'dest' => $locMak, 'sc' => $scenarioC,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Construction Equipment Spares',
                'weight' => 7400, 'volume' => 19.5, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => -6.50, 'pos_lng' => 115.80, 'pos_loc' => 'Eastern Java Sea Waypoint'
            ],
            // 14. IN TRANSIT - Flores Sea
            [
                'number' => 'CT-2026-0014', 'carrier' => $cEvergreen, 'orig' => $locSub, 'dest' => $locSyd, 'sc' => $scenarioC,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Processed Seafood Products',
                'weight' => 15200, 'volume' => 40.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => -8.10, 'pos_lng' => 120.20, 'pos_loc' => 'Flores Sea Southern Archipelagic Route'
            ],
            // 15. IN TRANSIT - South China Sea Midpoint
            [
                'number' => 'CT-2026-0015', 'carrier' => $cOne, 'orig' => $locSin, 'dest' => $locMnl, 'sc' => $scenarioB,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Semiconductor Wafers & Flash Memory',
                'weight' => 3200, 'volume' => 11.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => 11.50, 'pos_lng' => 114.20, 'pos_loc' => 'Central South China Sea Waypoint'
            ],
            // 16. IN TRANSIT - Bangka Strait
            [
                'number' => 'CT-2026-0016', 'carrier' => $cMsc, 'orig' => $locJkt, 'dest' => $locMed, 'sc' => $scenarioA,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Fast Moving Consumer Goods (FMCG)',
                'weight' => 13400, 'volume' => 42.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => -2.60, 'pos_lng' => 105.40, 'pos_loc' => 'Bangka Strait Coastal Channel'
            ],
            // 17. IN TRANSIT - Bali Strait
            [
                'number' => 'CT-2026-0017', 'carrier' => $cMaersk, 'orig' => $locSub, 'dest' => $locSyd, 'sc' => $scenarioC,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Handcrafted Furniture & Home Decor',
                'weight' => 8900, 'volume' => 48.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => -8.75, 'pos_lng' => 115.10, 'pos_loc' => 'Lombok Strait South Exit'
            ],
            // 18. IN TRANSIT - West Borneo Waters
            [
                'number' => 'CT-2026-0018', 'carrier' => $cOne, 'orig' => $locSin, 'dest' => $locMak, 'sc' => $scenarioB,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Petrochemical Resin Granules',
                'weight' => 21000, 'volume' => 44.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => 0.20, 'pos_lng' => 109.10, 'pos_loc' => 'Pontianak Coastal Sea Outer Track'
            ],
            // 19. DELIVERED - Rotterdam
            [
                'number' => 'CT-2026-0019', 'carrier' => $cMaersk, 'orig' => $locSin, 'dest' => $locRtm, 'sc' => $scenarioA,
                'status' => Shipment::STATUS_DELIVERED, 'cargo' => 'Organic Certified Spices & Vanilla',
                'weight' => 6500, 'volume' => 18.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => 51.9547, 'pos_lng' => 4.1486, 'pos_loc' => 'Port of Rotterdam Terminal Gate'
            ],
            // 20. DELIVERED - Los Angeles
            [
                'number' => 'CT-2026-0020', 'carrier' => $cOne, 'orig' => $locSin, 'dest' => $locLax, 'sc' => $scenarioB,
                'status' => Shipment::STATUS_DELIVERED, 'cargo' => 'Precision Optical Lenses & Microscopes',
                'weight' => 4200, 'volume' => 12.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => 33.7432, 'pos_lng' => -118.2673, 'pos_loc' => 'Los Angeles Berth 400 Consignee'
            ],
            // 21. IN TRANSIT - Tarakan / North Borneo
            [
                'number' => 'CT-2026-0021', 'carrier' => $cDhl, 'orig' => $locMak, 'dest' => $locMnl, 'sc' => $scenarioB,
                'status' => Shipment::STATUS_IN_TRANSIT, 'cargo' => 'Mining Drill Drillbits & Carbide Tools',
                'weight' => 5800, 'volume' => 15.0, 'delayed' => false, 'delay_h' => 0, 'sev' => 'NONE',
                'pos_lat' => 3.50, 'pos_lng' => 118.80, 'pos_loc' => 'Celebes Sea Northbound Vessel Corridor'
            ],
        ];

        foreach ($shipmentsDefinitions as $def) {
            $expectedDep = $now->copy()->subDays(rand(4, 15));
            $expectedArr = $now->copy()->addDays(rand(3, 14));
            $currentEta = $def['delayed'] ? $expectedArr->copy()->addHours($def['delay_h']) : $expectedArr->copy();

            $shipment = Shipment::updateOrCreate(
                ['shipment_number' => $def['number']],
                [
                    'customer_id' => $customer1->id,
                    'carrier_id' => $def['carrier']->id,
                    'origin_id' => $def['orig']->id,
                    'destination_id' => $def['dest']->id,
                    'scenario_id' => $def['sc']->id,
                    'status' => $def['status'],
                    'cargo_type' => $def['cargo'],
                    'total_weight_kg' => $def['weight'],
                    'total_volume_cbm' => $def['volume'],
                    'expected_departure' => $expectedDep,
                    'expected_arrival' => $expectedArr,
                    'current_eta' => $currentEta,
                    'actual_departure' => $expectedDep,
                    'actual_arrival' => $def['status'] === Shipment::STATUS_DELIVERED ? $expectedArr : null,
                    'is_delayed' => $def['delayed'],
                    'delay_hours' => $def['delay_h'],
                    'delay_severity' => $def['sev'],
                    'notes' => 'International consignment route: ' . $def['orig']->city . ' to ' . $def['dest']->city,
                ]
            );

            // Manifest Items
            ShipmentItem::updateOrCreate(
                ['shipment_id' => $shipment->id, 'item_description' => $def['cargo']],
                [
                    'quantity' => rand(50, 500),
                    'weight_kg' => $def['weight'],
                    'volume_cbm' => $def['volume'],
                    'hs_code' => '8471.60.00',
                ]
            );

            // Tracking Event with Sea Coordinates
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'event_type' => $def['status'] === Shipment::STATUS_DELIVERED ? 'DELIVERY_COMPLETED' : 'VESSEL_EN_ROUTE',
                'status_applied' => $def['status'],
                'event_time' => $now->copy()->subHours(rand(1, 12)),
                'location_name' => $def['pos_loc'],
                'latitude' => $def['pos_lat'],
                'longitude' => $def['pos_lng'],
                'description' => 'Real-time telemetry updated via AIS satellite tracking transponder.',
                'source' => 'CARRIER_API',
                'created_by_id' => null,
            ]);
        }

        // Remove legacy non-ocean carriers if no longer referenced
        Carrier::whereIn('code', ['SIA-CARGO', 'LINFOX'])->whereDoesntHave('shipments')->delete();

        // 4 ACTIVE EXCEPTIONS (matching the friend's 4 Exceptions count)
        $s1 = Shipment::where('shipment_number', 'CT-2026-0001')->first();
        $s2 = Shipment::where('shipment_number', 'CT-2026-0002')->first();
        $s4 = Shipment::where('shipment_number', 'CT-2026-0004')->first();
        $s5 = Shipment::where('shipment_number', 'CT-2026-0005')->first();

        ShipmentException::updateOrCreate(
            ['shipment_id' => $s1->id, 'exception_type' => ShipmentException::TYPE_CUSTOMS_HOLD],
            [
                'severity' => ShipmentException::SEVERITY_MEDIUM,
                'status' => ShipmentException::STATUS_OPEN,
                'root_cause' => 'European Union ICS2 customs import declaration flagged for dual-use classification.',
                'reported_at' => $now->copy()->subHours(10),
                'created_by_id' => $operator->id,
            ]
        );

        ShipmentException::updateOrCreate(
            ['shipment_id' => $s2->id, 'exception_type' => ShipmentException::TYPE_WEATHER_DELAY],
            [
                'severity' => ShipmentException::SEVERITY_HIGH,
                'status' => ShipmentException::STATUS_OPEN,
                'root_cause' => 'Typhoon alert in North Pacific corridor forcing southern 400 NM diversion.',
                'reported_at' => $now->copy()->subHours(14),
                'created_by_id' => $operator->id,
            ]
        );

        ShipmentException::updateOrCreate(
            ['shipment_id' => $s4->id, 'exception_type' => ShipmentException::TYPE_PORT_CONGESTION],
            [
                'severity' => ShipmentException::SEVERITY_MEDIUM,
                'status' => ShipmentException::STATUS_OPEN,
                'root_cause' => 'Berth congestion at European gateway causing 14-hour wait time at outer anchorage.',
                'reported_at' => $now->copy()->subHours(8),
                'created_by_id' => $operator->id,
            ]
        );

        ShipmentException::updateOrCreate(
            ['shipment_id' => $s5->id, 'exception_type' => ShipmentException::TYPE_DOCUMENTATION_ISSUE],
            [
                'severity' => ShipmentException::SEVERITY_LOW,
                'status' => ShipmentException::STATUS_OPEN,
                'root_cause' => 'Missing commercial invoice signature on electronic customs portal.',
                'reported_at' => $now->copy()->subHours(4),
                'created_by_id' => $operator->id,
            ]
        );

        // Audit Logs
        AuditLog::create([
            'user_id' => $admin->id,
            'action' => 'FLEET_SYNC',
            'auditable_type' => 'App\Models\Shipment',
            'auditable_id' => $s1->id,
            'old_values' => null,
            'new_values' => ['fleet_units_synced' => 21, 'status' => 'REALTIME_TRACKING_ONLINE'],
            'ip_address' => '127.0.0.1',
            'user_agent' => 'AIS Telemetry Ingest Service',
            'created_at' => $now,
        ]);
    }
}
