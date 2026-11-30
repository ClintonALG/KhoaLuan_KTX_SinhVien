<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Mã chi nhánh (A=Branch 1, B=Branch 2, ...)
        $branchCodes = ['A', 'B', 'C', 'D', 'E', 'F'];

        // Lấy tất cả IDs của các tầng (30 tầng)
        $floors = DB::table('floors')->select('id', 'branch_id', 'floor_number')->get();

        $roomsData = [];
        
        // CẬP NHẬT GIÁ MỚI: small rẻ nhất TỔNG TIỀN (Phù hợp phòng bé)
        $roomTypes = [
            // small (4 người) -> TỔNG RẺ NHẤT
            'small' => ['capacity' => 4, 'price_m' => 1200000, 'ratio' => 2], 
            // normal (6 người) -> TỔNG GIÁ TRUNG BÌNH
            'normal' => ['capacity' => 6, 'price_m' => 1500000, 'ratio' => 3], 
            // big (8 người) -> TỔNG ĐẮT NHẤT (nhưng rẻ nhất/người, mô hình KTX tiêu chuẩn)
            'big' => ['capacity' => 8, 'price_m' => 1600000, 'ratio' => 5],    
        ];

        // Tỷ lệ markup cho giá ngày (20% cao hơn trung bình tháng/28 ngày)
        $dailyMarkupRate = 1.20; 
        
        // Loop qua 30 tầng để tạo phòng
        foreach ($floors as $floor) {
            $branchIndex = $floor->branch_id - 1;
            $branchCode = $branchCodes[$branchIndex];
            $floorNumPadded = str_pad($floor->floor_number, 2, '0', STR_PAD_LEFT);
            
            // Mỗi tầng có 7-9 phòng
            $roomsPerFloor = rand(7, 9); 

            for ($i = 1; $i <= $roomsPerFloor; $i++) {
                $roomCodePadded = str_pad($i, 2, '0', STR_PAD_LEFT);
                $roomCode = $branchCode . $floorNumPadded . $roomCodePadded;

                // Chọn loại phòng ngẫu nhiên dựa trên tỉ lệ (ratio)
                $typePool = [];
                foreach ($roomTypes as $type => $data) {
                    for ($r = 0; $r < $data['ratio']; $r++) {
                        $typePool[] = $type;
                    }
                }
                $assignedType = $typePool[array_rand($typePool)];
                $typeData = $roomTypes[$assignedType];
                
                $capacity = $typeData['capacity'];
                $priceMonthly = $typeData['price_m'];
                
                // Giá ngày = (Giá tháng / 28 ngày) * 1.2 (markup 20%)
                $priceDaily = round(($priceMonthly / 28) * $dailyMarkupRate, 0);

                $roomsData[] = [
                    'room_code' => $roomCode,
                    'floor_id' => $floor->id,
                    'price_per_day' => $priceDaily,
                    'price_per_month' => $priceMonthly,
                    'capacity' => $capacity,
                    'current_occupancy' => 0,
                    'is_active' => true,
                    // Mô tả đơn giản hóa
                    'description' => 'Phòng loại ' . $assignedType . ' (Sức chứa: ' . $capacity . ' người) - Giá ' . number_format($priceMonthly) . ' VNĐ/tháng',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Chèn dữ liệu
        DB::table('rooms')->insert($roomsData);
    }
}