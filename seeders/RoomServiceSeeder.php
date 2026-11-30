<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RoomServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Lấy IDs của TẤT CẢ các phòng đã được tạo
        $roomIds = DB::table('rooms')->pluck('id')->toArray();

        // 2. Lấy IDs của TẤT CẢ 4 dịch vụ bắt buộc (Điện, Nước, Internet, Vệ sinh)
        // Vì chúng là các dịch vụ duy nhất còn lại, chúng ta lấy tất cả.
        $serviceIds = DB::table('services')->pluck('id')->toArray();
        
        $roomServicesData = [];

        // 3. Liên kết tất cả dịch vụ với tất cả phòng
        foreach ($roomIds as $roomId) {
            foreach ($serviceIds as $serviceId) {
                // Kiểm tra ràng buộc UNIQUE: room_id và service_id
                $roomServicesData[] = [
                    'room_id' => $roomId,
                    'service_id' => $serviceId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // 4. Chèn dữ liệu vào bảng pivot room_services
        // Tổng số bản ghi: (Số phòng x 4 dịch vụ) -> Khoảng (210-270) * 4 = 840 đến 1080 bản ghi
        DB::table('room_services')->insert($roomServicesData);
    }
}