# Hệ thống Quản lý Ký túc xá Sinh viên (QLKTXSV)

Đồ án tốt nghiệp KLCN_TH138 – Trần Anh Vũ, Vũ Đình Ân, Trần Huỳnh Đức Anh.

Repo này gồm 2 ứng dụng và dữ liệu mẫu:

| Thư mục | Vai trò | Công nghệ |
|---|---|---|
| `ql-ktx/` | Web admin + cổng sinh viên (Blade, server-rendered) | Laravel 12 / PHP 8.2+, Vite 7, Tailwind, Alpine.js |
| `dorm_app/` | Ứng dụng sinh viên trên mobile | Flutter 3.9+ / Dart 3.9+, Dio, flutter_bloc, go_router |
| `seeders/` | Bản sao các seeder dùng để tạo dữ liệu mẫu (không nằm trong autoload của Laravel) | PHP |
| các file `.docx`, `.pdf`, `.pptx` | Báo cáo, đề cương, slide bảo vệ | — |

> File `READNE.md` ở thư mục gốc là file trống do gõ nhầm tên; tài liệu chính là file `README.md` này.

## Trạng thái kiểm tra (30/11/2026)

| Hạng mục | Kết quả | Ghi chú |
|---|---|---|
| Frontend Laravel (`npm run build`) | OK | Node 22.18.0 / npm 11.16.0; Vite build thành công |
| Flutter (`flutter analyze`) | Chạy được, 76 cảnh báo | Không có lỗi biên dịch; phần lớn là `withOpacity`/`background` deprecated, import thừa, `avoid_print` |
| Flutter (`flutter build web --release`) | OK | Flutter 3.38.7 / Dart 3.10.7; chỉ có cảnh báo Wasm do `flutter_secure_storage_web` |
| Backend Laravel (`php artisan ...`, `composer test`) | **Chưa kiểm tra được** | Máy này có `C:\composer\composer.bat` nhưng **không có `php.exe`** trong PATH hoặc các đường dẫn cài đặt phổ biến. Cần cài PHP 8.2+ (kèm `pdo_pgsql`/`pdo_mysql`, `mbstring`, `openssl`, `gd`, `zip`, `curl`) rồi chạy lại các lệnh bên dưới. |
| Kết nối mobile ↔ backend | **Không dùng được ngay** | Flutter gọi `/api/*` (`lib/core/constants/api_endpoints.dart`), nhưng `ql-ktx/routes/api.php` đang **rỗng** và toàn bộ `app/Http/Controllers/Api/` đã bị xoá ở commit `436e4dc` ("deleted api"). Web hiện chỉ trả Blade HTML, không phải REST API. |

### Khôi phục API cho ứng dụng Flutter

```bash
cd ql-ktx
git checkout 436e4dc^ -- routes/api.php app/Http/Controllers/Api
# Bổ sung lại 2 dòng tạo Sanctum token trong Auth/AuthenticatedSessionController::store() nếu cần đăng nhập API:
#   $token = $request->user()->createToken('auth_token')->plainTextToken;
#   session(['api_token' => $token]);
php artisan migrate --seed
php artisan serve
```

Sau đó chạy app với địa chỉ API thật, ví dụ:

```bash
cd dorm_app
flutter run --dart-define=API_BASE_URL=http://10.0.2.2:8000/api
```

`API_BASE_URL` mặc định là chuỗi rỗng, nên nếu không truyền dart-define, app sẽ gọi request tới đường dẫn tương đối và không ra dữ liệu.

## Cài đặt backend (`ql-ktx/`)

Yêu cầu: PHP ≥ 8.2, Composer, Node.js ≥ 20 + npm, và một trong các DB: PostgreSQL, MySQL 8/MariaDB hoặc SQLite.

```bash
cd ql-ktx
composer install
copy .env.example .env        # Linux/macOS: cp .env.example .env
php artisan key:generate
```

Cấu hình DB trong `.env`. `.env.example` mặc định `DB_CONNECTION=sqlite`, nên cần tạo file `database/database.sqlite` trước khi migrate nếu dùng SQLite. `.env` hiện tại trong máy đang trỏ tới Supabase PostgreSQL (`DB_CONNECTION=pgsql`, port `6543`, `DB_SSLMODE=require`) – đây là thông tin thật, **không commit file `.env` lên git**.

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve             # http://localhost:8000
```

Tài khoản mẫu sau khi seed (`database/seeders/DatabaseSeeder.php`): `test@example.com` / `password` (vai trò `super_admin`), thêm 20 user `admin`/`staff` và 20 sinh viên (cùng mật khẩu `password`).

Các seeder trong thư mục gốc `seeders/` ( Amenity, Branch, Floor, Room, ... ) là bản sao dùng tay; muốn chạy qua artisan phải copy vào `ql-ktx/database/seeders/` và gọi trong `DatabaseSeeder`.

Kiểm tra backend:

```bash
composer test                 # php artisan config:clear && php artisan test
php artisan route:list        # nên có các route /api sau khi khôi phục API
php artisan migrate:status
```

## Cài đặt mobile (`dorm_app/`)

Yêu cầu: Flutter SDK ≥ 3.9.2 (đã kiểm tra với 3.38.7 / Dart 3.10.7).

```bash
cd dorm_app
flutter pub get
flutter analyze
flutter test
flutter run --dart-define=API_BASE_URL=<URL_API>
# build: flutter build apk --release  hoặc  flutter build web --release
```

Lưu ý: `flutter pub get` sẽ cập nhật `pubspec.lock` và các file `generated_plugin_registrant.*` cho đúng phiên bản Flutter đang dùng.

## Cấu hình ngoài (tuỳ chọn)

- Đăng nhập xã hội: `GOOGLE_CLIENT_ID/SECRET`, `FACEBOOK_*`, `GITHUB_*`, các callback trỏ về `http://localhost/ql-ktx/auth/...`.
- Thanh toán: `VNPAY_TMN_CODE`, `VNPAY_HASH_SECRET`, `VNPAY_RETURN_URL`; `ZALOPAY_*`.
- Mail: `MAIL_*` (SMTP Gmail).
- Chatbot: `GEMINI_API_KEY` / `OPENAI_API_KEY`.
- Đa ngôn ngữ Việt/Anh: `APP_LOCALE=vi`, `APP_FALLBACK_LOCALE=en`; đổi ngôn ngữ qua `/lang/{locale}`.

Tất cả giá trị trên nên đặt trong `.env` (đã được gitignore ở cả hai dự án); không lưu key thật vào README hay source code.
