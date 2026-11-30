# dorm_app — Ứng dụng sinh viên QLKTXSV

Ứng dụng Flutter cho sinh viên: đăng nhập, xem phòng, đặt phòng, hóa đơn, thanh toán, sửa chữa, thông báo và hồ sơ cá nhân.

Code theo kiến trúc layers: `lib/core` (constants, theme, network, utils), `lib/data` (datasources/models/repositories), `lib/domain` (entities/usecases), `lib/presentation` (bloc/screens/widgets), với `go_router` điều hướng và `flutter_bloc` quản lý trạng thái.

## Yêu cầu
- Flutter SDK ≥ 3.9.2 (đã kiểm tra với Flutter 3.38.7 / Dart 3.10.7)
- Backend Laravel tại `../ql-ktx/` với các route API được khôi phục (xem `../README.md`)

## Chạy

```bash
flutter pub get
flutter analyze
flutter test
flutter run --dart-define=API_BASE_URL=http://10.0.2.2:8000/api
```

Thay `10.0.2.2` bằng `localhost` nếu chạy trên Flutter Web/Desktop, hoặc IP LAN/thật của máy chủ API nếu chạy trên thiết bị. `API_BASE_URL` mặc định là `''` (xem `lib/core/constants/api_endpoints.dart`), nên bắt buộc phải truyền dart-define để app gọi đúng backend.

Build:

```bash
flutter build apk --release
flutter build web --release      # có cảnh báo Wasm từ flutter_secure_storage_web, build vẫn thành công
```

## Trạng thái kiểm tra (30/11/2026)
- `flutter analyze`: chạy được, 76 cảnh báo (chủ yếu `withOpacity`/`background` deprecated, import thừa, `avoid_print`, `depend_on_referenced_packages`), không có lỗi biên dịch.
- `flutter build web --release`: thành công.

`.env` trong thư mục này đang là bản copy cấu hình máy và chứa thông tin nhạy cảm; không commit file này.
