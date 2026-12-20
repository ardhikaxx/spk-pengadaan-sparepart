<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['username' => 'staf'],
            [
                'name' => 'Andi Rahmat',
                'email' => 'staf@procurement.co.id',
                'role' => UserRole::StafPengadaan,
                'password' => Hash::make('staf1234'),
                'email_verified_at' => now(),
            ],
        );
    }
}
