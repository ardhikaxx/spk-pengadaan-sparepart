<?php

namespace Database\Seeders;

use App\Enums\CriterionType;
use App\Models\Criterion;
use Illuminate\Database\Seeder;

class CriterionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $criteria = [
            [
                'code' => 'C1',
                'name' => 'Kritikalitas',
                'description' => 'Skala 1-5, makin kritis makin tinggi',
                'type' => CriterionType::Benefit,
                'data_source' => 'Wawancara divisi',
                'field_key' => 'criticality',
                'weight' => 30.00,
                'sort_order' => 1,
            ],
            [
                'code' => 'C2',
                'name' => 'Lead time',
                'description' => 'Makin lama datang, makin cepat harus dipesan',
                'type' => CriterionType::Benefit,
                'data_source' => 'SAP',
                'field_key' => 'lead_time_days',
                'weight' => 20.00,
                'sort_order' => 2,
            ],
            [
                'code' => 'C3',
                'name' => 'Selisih stok terhadap ROP',
                'description' => 'ROP dikurangi stok saat ini',
                'type' => CriterionType::Benefit,
                'data_source' => 'SAP',
                'field_key' => 'rop_gap',
                'weight' => 20.00,
                'sort_order' => 3,
            ],
            [
                'code' => 'C4',
                'name' => 'Riwayat pemakaian',
                'description' => 'Jumlah pakai 12 bulan terakhir',
                'type' => CriterionType::Benefit,
                'data_source' => 'SAP',
                'field_key' => 'annual_usage',
                'weight' => 20.00,
                'sort_order' => 4,
            ],
            [
                'code' => 'C5',
                'name' => 'Harga satuan',
                'description' => 'Makin mahal, makin menurunkan skor',
                'type' => CriterionType::Cost,
                'data_source' => 'SAP',
                'field_key' => 'unit_price',
                'weight' => 10.00,
                'sort_order' => 5,
            ],
        ];

        foreach ($criteria as $criterion) {
            Criterion::query()->updateOrCreate(
                ['code' => $criterion['code']],
                $criterion,
            );
        }
    }
}
