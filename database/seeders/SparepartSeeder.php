<?php

namespace Database\Seeders;

use App\Models\Sparepart;
use App\Models\UsageLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class SparepartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $spareparts = [
            [
                'material_number' => '10004521',
                'description' => 'Bearing 6310 ZZ',
                'current_stock' => 2,
                'rop' => 10,
                'lead_time_days' => 30,
                'annual_usage' => 24,
                'unit_price' => 450000,
                'criticality' => 5,
            ],
            [
                'material_number' => '10007788',
                'description' => 'Mechanical Seal 40 mm',
                'current_stock' => 0,
                'rop' => 3,
                'lead_time_days' => 60,
                'annual_usage' => 6,
                'unit_price' => 3200000,
                'criticality' => 5,
            ],
            [
                'material_number' => '10002210',
                'description' => 'V-Belt B-85',
                'current_stock' => 3,
                'rop' => 15,
                'lead_time_days' => 14,
                'annual_usage' => 40,
                'unit_price' => 85000,
                'criticality' => 3,
            ],
            [
                'material_number' => '10009134',
                'description' => 'Contactor 3P 40A',
                'current_stock' => 1,
                'rop' => 3,
                'lead_time_days' => 21,
                'annual_usage' => 10,
                'unit_price' => 620000,
                'criticality' => 4,
            ],
            [
                'material_number' => '10006672',
                'description' => 'Proximity Sensor M18',
                'current_stock' => 1,
                'rop' => 6,
                'lead_time_days' => 45,
                'annual_usage' => 12,
                'unit_price' => 380000,
                'criticality' => 4,
            ],
            [
                'material_number' => '10003905',
                'description' => 'Hydraulic Hose 1/2"',
                'current_stock' => 2,
                'rop' => 8,
                'lead_time_days' => 7,
                'annual_usage' => 18,
                'unit_price' => 150000,
                'criticality' => 2,
            ],
        ];

        $modelsByMaterial = [];
        foreach ($spareparts as $item) {
            $modelsByMaterial[$item['material_number']] = Sparepart::query()->updateOrCreate(
                ['material_number' => $item['material_number']],
                $item,
            );
        }

        if (UsageLog::query()->exists()) {
            return;
        }

        $staf = User::query()->where('username', 'staf')->first();

        $logs = [
            ['material' => '10002210', 'usage_date' => '2026-12-18', 'quantity' => 4, 'notes' => 'Penggantian rutin belt conveyor'],
            ['material' => '10004521', 'usage_date' => '2026-12-15', 'quantity' => 2, 'notes' => 'Maintenance motor pompa utama'],
            ['material' => '10003905', 'usage_date' => '2026-12-12', 'quantity' => 3, 'notes' => 'Perbaikan jalur hidrolik press'],
            ['material' => '10006672', 'usage_date' => '2026-12-09', 'quantity' => 1, 'notes' => 'Penggantian sensor lini sortir'],
            ['material' => '10009134', 'usage_date' => '2026-12-05', 'quantity' => 1, 'notes' => 'Penggantian kontaktor panel MCC'],
        ];

        foreach ($logs as $log) {
            $sparepart = $modelsByMaterial[$log['material']] ?? null;
            if ($sparepart === null) {
                continue;
            }

            UsageLog::query()->create([
                'sparepart_id' => $sparepart->id,
                'recorded_by' => $staf?->id,
                'usage_date' => $log['usage_date'],
                'quantity' => $log['quantity'],
                'notes' => $log['notes'],
            ]);
        }
    }
}
