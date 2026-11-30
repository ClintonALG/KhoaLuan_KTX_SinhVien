# HỆ THỐNG QUẢN LÝ KÝ TÚC XÁ SINH VIÊN HUIT  
**Đồ án tốt nghiệp ngành Công nghệ Thông tin**  
**Trường Đại học Công Thương TP. Hồ Chí Minh (HUIT)**  

**Nhóm: KLCN_TH138**  
- Trần Anh Vũ  
- Vũ Đình Ân  
- Trần Huỳnh Đức Anh

---

### MÔ TẢ DỰ ÁN
Hệ thống quản lý ký túc xá hiện đại, thân thiện, giúp sinh viên dễ dàng tìm phòng, đặt phòng, thanh toán trực tuyến, báo sửa chữa, nhận thông báo realtime và quản lý toàn bộ hoạt động KTX một cách khoa học.

### TÍNH NĂNG NỔI BẬT
| Vai trò           | Tính năng chính |
|-------------------|----------------------------------------------------------|
| **Sinh viên**     | Tìm & xem phòng chi tiết, Đặt phòng, Thanh toán VNPay/ZaloPay, Gia hạn/Chấm dứt hợp đồng, Báo sửa chữa, Nhận thông báo, Đánh giá phòng, Liên hệ hỗ trợ, Đăng nhập Google/FB/GitHub |
| **Quản trị viên / Nhân viên** | Quản lý chi nhánh – tầng – phòng, Quản lý sinh viên, Tạo hóa đơn tự động, Theo dõi thanh toán, Quản lý dịch vụ điện/nước, Xử lý yêu cầu sửa chữa, Gửi thông báo, Sao lưu dữ liệu, Báo cáo thống kê |
| **Hệ thống**      | Đa ngôn ngữ (Việt – Anh), Chatbot hỗ trợ 24/7, Responsive 100%, Giao diện hiện đại (Tailwind + Alpine.js) |

---

### YÊU CẦU HỆ THỐNG
- PHP ≥ 8.2 (kèm `pdo_pgsql` hoặc `pdo_mysql`, `mbstring`, `openssl`, `gd`, `zip`, `curl`)
- Composer
- Laravel 12.x (theo `composer.json` / `composer.lock`)
- PostgreSQL, MySQL 8/MariaDB hoặc SQLite
- Node.js ≥ 20 & NPM (Vite 7 để compile assets)
- VNPay / ZaloPay Sandbox (nếu muốn test thanh toán)

> Xem thêm trạng thái kiểm tra và hướng dẫn chạy ứng dụng Flutter trong `../README.md` ở thư mục gốc.

---

### CÀI ĐẶT NHANH

```bash
# 1. Clone dự án
git clone https://github.com/vuxjqk/ql-ktx.git
cd ql-ktx

# 2. Cài đặt dependencies
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

# 3. Cấu hình .env
# .env.example dùng SQLite: tạo file database/database.sqlite trước khi migrate.
# Hoặc dùng MySQL/PostgreSQL:
DB_CONNECTION=pgsql          # hoặc mysql
DB_HOST=127.0.0.1
DB_PORT=5432                 # 3306 nếu dùng MySQL
DB_DATABASE=ql_ktx
DB_USERNAME=...
DB_PASSWORD=...
DB_SSLMODE=require           # chỉ với PostgreSQL

# Mail (tuỳ chọn)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM_ADDRESS=no-reply@ktx.huit.edu.vn

# Thanh toán (tuỳ chọn)
VNPAY_TMN_CODE=...
VNPAY_HASH_SECRET=...
VNPAY_URL=https://sandbox.vnpayment.vn/paymentv2/vpcpay.html
VNPAY_RETURN_URL=http://localhost/ql-ktx/student/vnpay/callback

# Chatbot (tuỳ chọn)
GEMINI_API_KEY=...
```

Không commit file `.env` (chứa khoá thật); chỉ commit `.env.example`.

```bash
# 4. Chạy migration + seeder
php artisan migrate --seed

# 5. Cài đặt frontend
npm install && npm run build

# 6. Chạy server
php artisan serve
# Truy cập: http://localhost:8000
```

### KIỂM TRA

```bash
composer test           # config:clear + php artisan test
php artisan route:list
php artisan migrate:status
npm run build
```

### LƯU Ý VỀ API CHO APP FLUTTER
`routes/api.php` hiện đang rỗng và `app/Http/Controllers/Api/` đã bị xoá ở commit `436e4dc`; các route còn lại trong `routes/web.php` trả về Blade HTML. Để app `dorm_app/` gọi được REST API, khôi phục lại API trước:

```bash
git checkout 436e4dc^ -- routes/api.php app/Http/Controllers/Api
```

Sau đó bổ sung lại 2 dòng tạo Sanctum token trong `app/Http/Controllers/Auth/AuthenticatedSessionController.php::store()` nếu cần, rồi chạy `php artisan migrate --seed`.

### TÀI KHOẢN MẪU (SAU KHI SEED)
Vai trò: Super Admin  
Email: `test@example.com`  
Mật khẩu: `password`  
Ghi chú: Toàn quyền. Ngoài ra có 20 user `admin`/`staff` và 20 sinh viên, cùng mật khẩu `password`.

### CẤU TRÚC

```
app/Http/Controllers/Student    → Controller sinh viên
resources/views/student         → Giao diện sinh viên
resources/views                 → Giao diện quản trị
resources/views/auth            → Login, Register, Reset password
resources/views/emails          → Template email
database/seeders                → Dữ liệu mẫu
../seeders                      → Bản sao seeder (dùng tay, copy vào database/seeders nếu cần)
```
