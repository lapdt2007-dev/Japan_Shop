# Japan Shop: bản tích hợp đầy đủ (từ project React/TypeScript)

Zip này là **toàn bộ project Laravel** đã tích hợp, **không gồm** `vendor/`, `node_modules/` và `.env`.

## Cài đặt
Nếu đã có project chạy sẵn: giải nén **đè lên** thư mục hiện tại (vendor và .env của bạn không bị đụng).
Nếu cài mới:
```
composer install
cp .env.example .env     # rồi điền DB_*, chạy: php artisan key:generate
npm install && npm run build
```
Sau đó chạy:
```
php artisan migrate                              # tạo bảng home_banners, site_settings + cột products.search_text (tự điền cho SP cũ)
php artisan db:seed --class=HomeBannerSeeder     # 4 banner mặc định
php artisan storage:link                         # nếu chưa chạy
php artisan view:clear && php artisan config:clear
```

## Đã tích hợp
| Tính năng | Ở đâu |
|---|---|
| Banner 2x2 do admin chọn (thay sản phẩm ngẫu nhiên), tự chuyển ảnh 3–8s | `partials/home-banners`, `public/css/home-banners.css`, `public/js/home-banners.js` |
| Video dọc bên phải trang chủ (thay panel chào mừng, đã bỏ) | `partials/home-video`, bảng `site_settings`, file mặc định `public/videos/` |
| Trang admin sửa banner **và video** | `/admin/banners` (AdminBannerController) |
| Layout admin dùng chung (topbar + sidebar đầy đủ cho mọi trang admin) | `resources/views/layouts/admin.blade.php`, `public/css/admin-layout.css` |
| Thống kê admin: doanh thu 7 ngày, đơn theo trạng thái, top bán chạy, sắp hết hàng | `/admin/stats` (AdminStatsController) |
| Tìm kiếm không dấu ("ao khoac" ra "Áo khoác") | cột `products.search_text` + scope `filter` trong `Product` |
| Đa ngôn ngữ vi/en/ja + chuyển ngôn ngữ | `lang/{vi,en,ja}/shop.php`, middleware `SetLocale`, menu ngôn ngữ ở header trang chủ |
| Giá theo ngôn ngữ (VND/USD/JPY) trên thẻ sản phẩm | `App\Support\Money` |
| Loading + chặn bấm đặt hàng 2 lần | `<x-loading>`, `public/js/shop-loading.js`, `client/checkout.blade.php` |
| Trang lỗi 403/404/419/500/503 (3 ngôn ngữ) | `resources/views/errors/*` |
| Component `<x-error-message>`, `<x-empty-state>` | `resources/views/components/` |
| Validate sản phẩm: tên ≥ 3 ký tự, giá > 0 | `AdminProductController` |

## Layout admin thống nhất
Mọi trang admin (đơn hàng, chi tiết đơn, sản phẩm, thêm/sửa sản phẩm, phản hồi, banner & video, thống kê) giờ dùng chung `layouts/admin.blade.php`:
- Topbar: logo, ô tìm kiếm (trang nào có thì hiện), Xem website, Thống kê, Phản hồi, menu tài khoản (Đăng xuất).
- Sidebar: Thống kê, Q.lý đơn hàng, Q.lý sản phẩm, Thêm sản phẩm, Banner & video, Phản hồi khách hàng; mục đang mở tự sáng lên.
- Thông báo thành công/lỗi hiển thị một chỗ trong layout, không còn lặp ở từng trang.
Trang admin mới sau này chỉ cần: `@extends('layouts.admin')`, `@section('title', '...')`, `@section('content') ... @endsection`.

## Lưu ý
- Upload video cần PHP cho phép file lớn: `upload_max_filesize` và `post_max_size` phải ≥ 20M (file `config/php.ini` của project đang là 10M, hãy nâng lên nếu muốn upload video gần 20 MB).
- Đa ngôn ngữ hiện áp dụng cho **trang chủ, thẻ sản phẩm, trang lỗi**. Các trang khác (giỏ hàng, thanh toán, đơn hàng, admin...) vẫn tiếng Việt. Tên sản phẩm/danh mục lấy từ DB nên không tự dịch.
- Giá USD/JPY chỉ để **tham khảo** (27.000đ = 1$, 179đ = 1¥); giỏ hàng và đơn hàng vẫn tính bằng VND.
- Ngôn ngữ mặc định đã đổi thành `vi` (config/app.php).
- Thống kê dùng múi giờ của app (`config/app.php` đang là UTC). Muốn đúng ngày Việt Nam, đổi `'timezone' => 'Asia/Ho_Chi_Minh'`.
- Đã xóa 5 file rỗng thừa ở thư mục gốc (tên như `getSize()`, `hasFile('thumbnail')`...) do lệnh gõ nhầm.
- Chưa chạy thử bằng PHP trong môi trường của mình: hãy mở thử trang chủ, /admin/banners, /admin/stats, tìm "ao khoac", đổi ngôn ngữ và một URL bậy (trang 404).

## File mới / file sửa
Mới: app/Support/Money.php · app/Models/HomeBanner.php · app/Http/Middleware/SetLocale.php · app/Http/Controllers/{AdminBannerController,AdminStatsController,LocaleController}.php · database/migrations/2026_12_01_00000{1,2}_*.php · database/seeders/HomeBannerSeeder.php · lang/{vi,ja}/shop.php, lang/en/shop.php · các view/css/js/ảnh nêu ở bảng trên.
Sửa: HomeController · Product (model) · Kernel · config/app.php · routes/web.php · AdminProductController · home.blade · components/product-card · client/checkout.blade · admin/orders/index.blade (thêm link Thống kê, Banner).
