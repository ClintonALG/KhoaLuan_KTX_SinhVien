<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Lấy ID của một Admin để làm người gửi (user_id)
        $adminId = DB::table('users')
                     ->where('role', 'admin')
                     ->pluck('id')
                     ->first();

        if (!$adminId) {
            echo "Lỗi: Không tìm thấy người dùng có vai trò 'admin' để gửi thông báo.\n";
            return;
        }

        $notifications = [
            // 1. Nhắc nhở Thanh toán Hóa đơn
            [
                'title' => 'Nhắc nhở Thanh toán Hóa đơn Tháng 11',
                'content' => 'Hóa đơn tiền phòng và dịch vụ tháng 11 sẽ đến hạn thanh toán vào ngày 05/12/2025. Vui lòng hoàn tất thanh toán trước thời hạn để tránh bị phạt phí trễ.',
                'user_id' => $adminId,
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(5),
            ],
            
            // 2. Thông báo Bảo trì Hệ thống Nước
            [
                'title' => 'Thông báo Bảo trì Hệ thống Nước KTX Cơ sở 1',
                'content' => 'Hệ thống cấp nước khu vực KTX Cơ sở 1 sẽ tạm ngưng hoạt động từ 8h00 đến 12h00 ngày 26/11/2025 để tiến hành bảo trì định kỳ. Sinh viên vui lòng trữ nước trước thời gian trên.',
                'user_id' => $adminId,
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],

            // 3. Cập nhật Quy định về giờ giấc KTX
            [
                'title' => 'Cập nhật Quy định về giờ giấc KTX',
                'content' => 'Kể từ ngày 01/12/2025, giờ đóng cửa cổng KTX sẽ là 23:00 hàng ngày. Sinh viên cần ra vào sau giờ này phải đăng ký trước với ban quản lý.',
                'user_id' => $adminId,
                'created_at' => Carbon::now()->subDays(10),
                'updated_at' => Carbon::now()->subDays(10),
            ],

            // 4. Mời tham gia Hội nghị Sinh viên 5 Tốt
            [
                'title' => 'Mời tham gia Hội nghị Sinh viên 5 Tốt',
                'content' => 'Ban quản lý KTX trân trọng mời các bạn sinh viên tham gia Hội nghị Sinh viên 5 Tốt vào ngày 03/12/2025 tại Hội trường A.',
                'user_id' => $adminId,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // 5. Thông báo Diễn tập PCCC
            [
                'title' => 'Thông báo Diễn tập PCCC bắt buộc',
                'content' => 'Tất cả sinh viên KTX phải tham gia buổi diễn tập phòng cháy chữa cháy vào 15h00, Thứ Bảy, ngày 07/12/2025 tại sân B. Vắng mặt không lý do sẽ bị xử lý theo quy định.',
                'user_id' => $adminId,
                'created_at' => Carbon::now()->subDays(15),
                'updated_at' => Carbon::now()->subDays(15),
            ],
            
            // 6. Thông báo Cắt điện đọc đồng hồ
            [
                'title' => 'Thông báo Tạm ngưng Điện để ghi nhận chỉ số',
                'content' => 'Ban quản lý sẽ cắt điện toàn bộ các phòng tại KTX Cơ sở 3 từ 13h00 đến 14h00 ngày 27/11/2025 để chốt chỉ số điện/nước hàng tháng. Vui lòng tắt các thiết bị điện trước thời gian trên.',
                'user_id' => $adminId,
                'created_at' => Carbon::now()->subDays(1),
                'updated_at' => Carbon::now()->subDays(1),
            ],

            // 7. Thông báo Tìm thấy đồ thất lạc
            [
                'title' => 'Tìm thấy Ví/Bóp thất lạc',
                'content' => 'Ban quản lý vừa nhận được một chiếc ví (màu đen) tại khu vực sảnh KTX Cơ sở 2. Sinh viên làm mất vui lòng đến văn phòng tầng 1 để xác nhận và nhận lại.',
                'user_id' => $adminId,
                'created_at' => Carbon::now()->subHours(5),
                'updated_at' => Carbon::now()->subHours(5),
            ],
            
            // 8. Cảnh báo Bảo mật: Thay đổi mật khẩu
            [
                'title' => 'Cảnh báo Bảo mật: Thay đổi mật khẩu định kỳ',
                'content' => 'Để đảm bảo an toàn thông tin, hệ thống yêu cầu tất cả người dùng đổi mật khẩu định kỳ mỗi 90 ngày. Vui lòng đổi mật khẩu trước ngày 30/12/2025.',
                'user_id' => $adminId,
                'created_at' => Carbon::now()->subDays(20),
                'updated_at' => Carbon::now()->subDays(20),
            ],
            
            // 9. Thông báo Đăng ký phòng mới
            [
                'title' => 'Thông báo Đăng ký phòng KTX Hè 2026',
                'content' => 'Sinh viên có nhu cầu ở lại KTX trong kỳ nghỉ hè 2026 vui lòng đăng ký trên hệ thống từ ngày 15/03/2026. Ưu tiên sinh viên khóa cuối.',
                'user_id' => $adminId,
                'created_at' => Carbon::now()->subMonth(1),
                'updated_at' => Carbon::now()->subMonth(1),
            ],
            
            // 10. Nhắc nhở trả phòng
            [
                'title' => 'Quy trình và Thời gian Check-out cuối kỳ',
                'content' => 'Sinh viên kết thúc hợp đồng hoặc chuyển phòng vui lòng hoàn tất thủ tục trả phòng, trả lại chìa khóa và kiểm tra tài sản phòng trước 17h00 ngày 20/12/2025.',
                'user_id' => $adminId,
                'created_at' => Carbon::now()->subDays(7),
                'updated_at' => Carbon::now()->subDays(7),
            ],
        ];

        DB::table('notifications')->insert($notifications);
    }
}