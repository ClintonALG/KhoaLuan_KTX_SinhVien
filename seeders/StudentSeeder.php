<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $majorCodes = ['TH', 'CN', 'QT', 'KT', 'CK', 'XD', 'DL', 'TA']; 
        $courseYears = [14, 15, 16, 17, 18]; 

        // ĐẢM BẢO MẢNG NÀY ĐÃ ĐƯỢC KHỞI TẠO VÀ KHÔNG RỖNG
        $addresses = [
            'Hà Nội, Việt Nam', 'Hồ Chí Minh, Việt Nam', 'Đà Nẵng, Việt Nam', 
            'Hải Phòng, Việt Nam', 'Cần Thơ, Việt Nam', 'Nghệ An, Việt Nam',
            'Thanh Hóa, Việt Nam', 'Quảng Nam, Việt Nam', 'Bình Dương, Việt Nam',
            'Đồng Nai, Việt Nam', 'Tiền Giang, Việt Nam', 'An Giang, Việt Nam',
            'Khánh Hòa, Việt Nam', 'Gia Lai, Việt Nam', 'Lâm Đồng, Việt Nam',
        ];

        // 1. Lấy tất cả user có role là 'student' (600 bản ghi)
        $studentUsers = DB::table('users')
                            ->select('id')
                            ->where('role', 'student')
                            ->get();

        $studentsData = [];
        
        // 2. Tạo dữ liệu chi tiết cho 600 sinh viên
        foreach ($studentUsers as $index => $user) {
            
            // ... (Logic tạo $className, $finalStudentCode, $dateOfBirth không đổi)
            $course = $courseYears[array_rand($courseYears)];
            $majorCode = $majorCodes[array_rand($majorCodes)];
            $classNumber = str_pad(rand(1, 15), 2, '0', STR_PAD_LEFT);
            $classType = (rand(0, 1) === 0) ? 'DH' : 'CD'; 
            $className = $course . $classType . $majorCode . $classNumber; 
            
            $userIdPadded = str_pad($user->id, 6, '0', STR_PAD_LEFT);
            $finalStudentCode = $course . '01' . $userIdPadded; 
            
            $birthYear = rand(2004, 2007);
            $maxDayOfBirth = ($birthYear == 2007) 
                ? Carbon::create(2007, 11, 24) 
                : Carbon::create($birthYear, 12, 31);
            
            $dateOfBirth = Carbon::createFromTimestamp(rand(
                Carbon::create($birthYear, 1, 1)->timestamp,
                $maxDayOfBirth->timestamp
            ))->format('Y-m-d');
            
            $gender = ($index % 2 == 0) ? 'male' : 'female'; 

            $studentsData[] = [
                'user_id' => $user->id,
                'student_code' => $finalStudentCode,
                'class' => $className,
                'date_of_birth' => $dateOfBirth,
                'gender' => $gender,
                'phone' => '09' . str_pad(rand(10000000, 99999999), 8, '0', STR_PAD_LEFT),
                // LỖI XẢY RA Ở ĐÂY - ĐÃ KHẮC PHỤC BẰNG VIỆC KHỞI TẠO $addresses
                'address' => $addresses[array_rand($addresses)],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        DB::table('students')->insert($studentsData);
    }
}