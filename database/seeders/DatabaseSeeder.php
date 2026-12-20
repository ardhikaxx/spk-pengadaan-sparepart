<?php

namespace Database\Seeders;

use App\Models\MooraCalculation;
use App\Models\User;
use App\Services\MooraCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CriterionSeeder::class,
            SparepartSeeder::class,
        ]);

        if (! MooraCalculation::query()->exists()) {
            $staf = User::query()->where('username', 'staf')->first();
            app(MooraCalculator::class)->calculateAndPersist(
                user: $staf,
                calculatedAt: Carbon::create(2026, 12, 19, 9, 30, 0, 'Asia/Jakarta')->utc(),
                notes: 'Perhitungan awal data contoh SAP periode Desember 2026',
            );
        }
    }
}
