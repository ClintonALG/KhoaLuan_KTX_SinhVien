<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AmenitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $amenities = [
            // 1. Giường & Nội thất (Đa dạng hóa theo loại phòng)
            [
                'name' => 'Giường tầng cơ bản (Giường & Tủ rời)',
                'description' => 'Giường tầng thông thường, tủ quần áo và bàn học được đặt riêng biệt, phù hợp cho phòng 6-8 người (phòng tiêu chuẩn).',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Giường tầng tích hợp (Giường hộp)',
                'description' => 'Giường tầng kèm bàn học, giá sách và tủ đồ cá nhân bên dưới, tối ưu không gian và đảm bảo sự riêng tư (phòng cao cấp).',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Giường đơn (Phòng 2 người)',
                'description' => 'Phòng chỉ có 2 giường đơn (không phải giường tầng), dành cho phòng cao cấp ít người.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tủ locker cá nhân (có khóa)',
                'description' => 'Tủ đồ riêng biệt, an toàn cho mỗi sinh viên.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2. Tiện ích Học tập & Không gian
            [
                'name' => 'Bàn học cá nhân kèm đèn',
                'description' => 'Khu vực học tập riêng, có đèn chiếu sáng chuyên dụng (ánh sáng vàng/trắng ấm).',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mạng LAN có dây (Tốc độ cao)',
                'description' => 'Cung cấp cổng mạng LAN tại mỗi bàn học.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Phòng có ban công',
                'description' => 'Phòng có ban công riêng, thoáng mát.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Diện tích lớn (Phòng VIP)',
                'description' => 'Phòng có diện tích rộng hơn tiêu chuẩn (ví dụ: >25m²).',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3. Thiết bị Sinh hoạt & Gia dụng
            [
                'name' => 'Máy lạnh',
                'description' => 'Hệ thống điều hòa không khí.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tủ lạnh mini (dùng chung)',
                'description' => 'Tủ lạnh nhỏ cho sinh viên trữ đồ ăn/thức uống.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Máy sấy tóc (Dùng chung trong phòng)',
                'description' => 'Tiện ích sinh hoạt cơ bản được trang bị sẵn.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sào/Dây phơi đồ cố định',
                'description' => 'Thiết bị phơi quần áo trong phòng hoặc ngoài ban công.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gương soi toàn thân',
                'description' => 'Gương soi lớn lắp đặt bên trong phòng.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lưới chống muỗi/côn trùng',
                'description' => 'Lắp đặt tại cửa sổ/ban công.',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 4. Vệ sinh & Nước
            [
                'name' => 'Bình nóng lạnh',
                'description' => 'Thiết bị cung cấp nước nóng cho phòng tắm.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'WC khép kín',
                'description' => 'Phòng có nhà vệ sinh và phòng tắm riêng biệt bên trong.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('amenities')->insert($amenities);
    }
}