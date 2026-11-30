<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('password'); // Tất cả mật khẩu là 'password'
        $users = [];

        // 1. SUPER_ADMIN (1 người)
        $users[] = [
            'name' => 'SuperAdmin',
            'email' => 'test@example.com',
            'email_verified_at' => now(),
            'password' => $password,
            'role' => 'super_admin',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // 2. ADMIN (6 người)
        $admin_names = ['Nguyễn Văn An', 'Trần Thị Bình', 'Lê Văn Cường', 'Phạm Thị Duyên', 'Hoàng Minh Đức', 'Võ Thị Hồng'];
        for ($i = 1; $i <= 6; $i++) {
            $users[] = [
                'name' => $admin_names[$i - 1],
                'email' => 'admin' . str_pad($i, 2, '0', STR_PAD_LEFT) . '@huit.edu.com',
                'email_verified_at' => now(),
                'password' => $password,
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // 3. STAFF (30 người)
        // Tạo tên chung cho Staff
        for ($i = 1; $i <= 30; $i++) {
            $users[] = [
                'name' => 'Nhân viên ' . $i,
                'email' => 'staff' . str_pad($i, 2, '0', STR_PAD_LEFT) . '@huit.edu.com',
                'email_verified_at' => now(),
                'password' => $password,
                'role' => 'staff',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // 4. STUDENT (600 người)
        // Tạo tên chung cho Student
        for ($i = 1; $i <= 600; $i++) {
            $users[] = [
                'name' => 'Sinh viên ' . $i,
                'email' => 'student' . str_pad($i, 3, '0', STR_PAD_LEFT) . '@huit.edu.com',
                'email_verified_at' => now(),
                'password' => $password,
                'role' => 'student',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Chèn tất cả user vào database
        DB::table('users')->insert($users);
    }
}