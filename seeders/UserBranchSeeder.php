<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserBranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Lấy tất cả IDs của 6 chi nhánh KTX
        $branchIds = DB::table('branches')->pluck('id')->toArray();

        // 2. Lấy IDs của các users có role 'admin' và 'staff' (đã tạo 6 admin và 30 staff)
        $adminUsers = DB::table('users')
                        ->where('role', 'admin')
                        ->orderBy('id') // Đảm bảo thứ tự gán tuần tự
                        ->pluck('id')
                        ->toArray();

        $staffUsers = DB::table('users')
                        ->where('role', 'staff')
                        ->orderBy('id') // Đảm bảo thứ tự gán tuần tự
                        ->pluck('id')
                        ->toArray();

        $userBranchesData = [];
        $adminIndex = 0;
        $staffIndex = 0;

        // 3. Gán Admin và Staff cho từng Branch
        foreach ($branchIds as $branchId) {
            // Gán 1 Admin cho chi nhánh
            if (isset($adminUsers[$adminIndex])) {
                $userBranchesData[] = [
                    'user_id' => $adminUsers[$adminIndex],
                    'branch_id' => $branchId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $adminIndex++;
            }

            // Gán 5 Staff cho chi nhánh
            for ($i = 0; $i < 5; $i++) {
                if (isset($staffUsers[$staffIndex])) {
                    $userBranchesData[] = [
                        'user_id' => $staffUsers[$staffIndex],
                        'branch_id' => $branchId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $staffIndex++;
                }
            }
        }

        // 4. Chèn dữ liệu vào bảng pivot user_branches (Tổng 36 bản ghi)
        DB::table('user_branches')->insert($userBranchesData);
    }
}