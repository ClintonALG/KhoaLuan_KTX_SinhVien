<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            // 1. Điện (Vẫn giữ tính phí)
            [
                'name' => 'Điện',
                'unit' => 'kWh',
                'unit_price' => 4000,
                'free_quota' => 10.00,
                'is_mandatory' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 2. Nước (Vẫn giữ tính phí)
            [
                'name' => 'Nước',
                'unit' => 'm3',
                'unit_price' => 15000,
                'free_quota' => 4.00,
                'is_mandatory' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 3. Internet (ĐÃ SỬA: Miễn phí - unit_price = 0)
            [
                'name' => 'Internet',
                'unit' => 'Tháng',
                'unit_price' => 0, 
                'free_quota' => 0.00,
                'is_mandatory' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // 4. Vệ sinh (ĐÃ SỬA: Miễn phí - unit_price = 0)
            [
                'name' => 'Vệ sinh',
                'unit' => 'Tháng',
                'unit_price' => 0,
                'free_quota' => 0.00,
                'is_mandatory' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('services')->insert($services);
    }
}