<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomAmenitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Lấy tất cả Rooms
        $rooms = DB::table('rooms')->select('id', 'capacity', 'price_per_month')->get();
        $amenities = DB::table('amenities')->pluck('id', 'name')->toArray();
        $roomAmenitiesData = [];

        // Hằng số cho các loại phòng (dựa trên giá tháng đã defined trong RoomSeeder)
        $ROOM_PRICE = [
            'small' => 1200000, 
            'normal' => 1500000, 
            'big' => 1600000,    
        ];

        // Mẫu tiện nghi cơ bản áp dụng cho mọi phòng
        $baseAmenities = [
            'Tủ locker cá nhân (có khóa)',
            'Bàn học cá nhân kèm đèn', 
            'Quạt trần/treo tường',
            'Sào/Dây phơi đồ cố định',
            'Lưới chống muỗi/côn trùng',
            'WC khép kín', 
            'Gương lớn & Kệ đựng đồ vệ sinh',
        ];

        foreach ($rooms as $room) {
            $price = $room->price_per_month;
            
            // Xác định loại phòng dựa trên giá
            $roomType = match ($price) {
                $ROOM_PRICE['small'] => 'small', 
                $ROOM_PRICE['normal'] => 'normal',
                default => 'big',
            };
            
            $roomAmenities = $baseAmenities;

            // Logic phân loại Giường và Tiện ích theo CAPACITY và GIÁ TRỊ (small là tốt nhất)
            
            if ($roomType === 'big') { 
                // Phòng 8 người, TỔNG ĐẮT NHẤT nhưng TIÊU CHUẨN THẤP NHẤT
                $roomAmenities[] = 'Giường tầng cơ bản (Giường & Tủ rời)';
            }
            
            if ($roomType === 'normal') {
                // Phòng 6 người, TRUNG BÌNH
                $roomAmenities[] = 'Giường tầng cơ bản (Giường & Tủ rời)';
                $roomAmenities[] = 'Máy lạnh';
            }
            
            if ($roomType === 'small') { 
                // Phòng 4 người, TỔNG RẺ NHẤT nhưng GIÁ TRỊ TỐT NHẤT
                $roomAmenities[] = 'Giường tầng tích hợp (Giường hộp)';
                $roomAmenities[] = 'Máy lạnh';
                $roomAmenities[] = 'Bình nóng lạnh';
                $roomAmenities[] = 'Phòng có ban công';
                $roomAmenities[] = 'Mạng LAN có dây (Tốc độ cao)';
            }
            
            // Chuẩn bị dữ liệu để insert (loại bỏ trùng lặp)
            foreach (array_unique($roomAmenities) as $name) {
                $amenityId = $amenities[$name] ?? null;
                if ($amenityId) {
                    $roomAmenitiesData[] = [
                        'room_id' => $room->id,
                        'amenity_id' => $amenityId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        DB::table('room_amenities')->insert($roomAmenitiesData);
    }
}