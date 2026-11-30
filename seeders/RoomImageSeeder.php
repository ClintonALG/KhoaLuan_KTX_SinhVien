<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RoomImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Lấy tất cả Rooms cùng với thông tin Giới tính của Tầng
        $rooms = DB::table('rooms')
                    ->join('floors', 'rooms.floor_id', '=', 'floors.id')
                    ->select('rooms.id', 'floors.gender_type')
                    ->get();

        // 2. Định nghĩa các đường dẫn ảnh cố định
        
        // Ảnh Cố định cho Phòng NỮ (Sử dụng 4 link bạn gửi trước đó)
        $femalePaths = [
            'room_images/Zjw2ptQPTN7hFVCf4raKTcliqQ2VU4D3BCdMOOGk.png',
            'room_images/e9iWJoBvW0D9V72erhIM69fUdTSk9GxSGb3zTr3o.png',
            'room_images/1Rv2uxSEQsPyzaRlhWGR9CYFHM2ZLfpx2RCdIxPe.png',
            'room_images/V5ZllEVQCFpoPHJA1Hki9kEXNYwzFLxsOCHsdJt6.png',
        ];

        // Ảnh Cố định cho Phòng NAM (4 link bạn vừa gửi)
        $malePaths = [
            'room_images/iiniMHScnMhLGGH4aRybqkdB0m23FpVMLeFQzDAV.png',
            'room_images/yjO6mqQF2Xmc1PEY5MwVYzc8TcfWCfUp1JNTuRuw.png',
            'room_images/OpOE5B57NVl7A1UKTrZhiYWV5qzM9Ox5yJTfN2I6.png',
            'room_images/Nee4y142NKCah5UhNDMqa67CeAxAHl8oVvdCKA4E.png',
        ];

        $roomImagesData = [];

        foreach ($rooms as $room) {
            
            if ($room->gender_type === 'female') {
                $pathsToAssign = $femalePaths;
            } elseif ($room->gender_type === 'male') {
                $pathsToAssign = $malePaths;
            } else {
                // Tầng mixed (Nếu có) sẽ sử dụng ảnh Nam/Nữ xen kẽ
                $pathsToAssign = (rand(0, 1) === 0) ? $malePaths : $femalePaths;
            }

            // Áp dụng 4 ảnh cố định cho từng phòng
            foreach ($pathsToAssign as $path) {
                $roomImagesData[] = [
                    'room_id' => $room->id,
                    'image_path' => $path,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        // Chèn dữ liệu vào bảng room_images
        DB::table('room_images')->insert($roomImagesData);
    }
}