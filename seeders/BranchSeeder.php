<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $branches = [
            [
                'name' => 'KTX Cơ sở 1',
                'address' => '140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'KTX Cơ sở 2',
                'address' => '93/29 Bờ Bao Tân Thắng, P. Sơn Kỳ, Q. Tân Phú, TP.HCM',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'KTX Cơ sở 3',
                'address' => '362 Ung Văn Khiêm, P. 25, Q. Bình Thạnh, TP.HCM',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'KTX Cơ sở 4',
                'address' => '1061 Nguyễn Ảnh Thủ, P. Tân Chánh Hiệp, Q. 12, TP.HCM',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'KTX Cơ sở 5',
                'address' => '79/11 Bùi Quang Là, P. 12, Q. Gò Vấp, TP.HCM',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'KTX Cơ sở 6 (ĐN)',
                'address' => 'Ký túc xá Liên Chiểu, Đường Nguyễn Lương Bằng, Hòa Hiệp Nam, Liên Chiểu, Đà Nẵng',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('branches')->insert($branches);
    }
}