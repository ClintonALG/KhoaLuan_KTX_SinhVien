<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FloorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Lấy IDs của các Branch đã được tạo (từ 1 đến 6)
        $branchIds = DB::table('branches')->pluck('id')->toArray();
        $floors = [];

        // Định nghĩa 3 cấu hình tầng dựa trên quy tắc (Nữ ở dưới)
        $branchConfigurations = [
            // KTX Cơ sở 1 & 2: Cấu hình 4 tầng (2 Nữ, 2 Nam)
            4 => ['female', 'female', 'male', 'male'],
            // KTX Cơ sở 3 & 4: Cấu hình 5 tầng (2 Nữ, 3 Nam)
            5 => ['female', 'female', 'male', 'male', 'male'],
            // KTX Cơ sở 5 & 6: Cấu hình 6 tầng (3 Nữ, 3 Nam)
            6 => ['female', 'female', 'female', 'male', 'male', 'male'],
        ];

        // Áp dụng cấu hình cho 6 chi nhánh
        foreach ($branchIds as $index => $branchId) {
            $configKey = ($index % 3) + 4; // Lặp lại cấu hình 4, 5, 6
            $floorLayout = $branchConfigurations[$configKey];
            
            foreach ($floorLayout as $floorNum => $genderType) {
                $floors[] = [
                    'floor_number' => $floorNum + 1, // Tầng bắt đầu từ 1
                    'branch_id' => $branchId,
                    'gender_type' => $genderType,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Chèn 30 bản ghi (2x4 + 2x5 + 2x6 = 8 + 10 + 12 = 30 tầng)
        DB::table('floors')->insert($floors);
    }
}