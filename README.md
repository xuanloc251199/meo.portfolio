# Meo Portfolio (Laravel)

Website portfolio cá nhân của Mai Xuân Lộc (template Braxton), đã được chuyển từ HTML tĩnh sang **Laravel 12**.

## Yêu cầu

- PHP >= 8.2
- Composer

## Cài đặt & chạy

```bash
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed  # tạo DB (SQLite) + đổ dữ liệu portfolio
php artisan storage:link
php artisan serve
```

Hoặc chạy qua Laragon: truy cập `http://meo.portfolio.test` (file `.htaccess` ở gốc đã rewrite vào `public/`).

## Trang quản trị (Filament)

- URL: `/admin` — đăng nhập bằng `maixuanloc0101@gmail.com` / `meo-admin-2026` (**đổi mật khẩu sau khi đăng nhập lần đầu**).
- Quản lý được: **Projects** (portfolio — có loại dự án design/photography/video/web/app/uiux và **album nhiều ảnh**), **Tags** (chia Định dạng / Hạng mục), **Tools**, **Services**, **Resume entries** (education/experience), **Achievements**, **Settings** (tên, headline, SĐT, email, link CV, mạng xã hội…).
- Các bảng hỗ trợ kéo-thả để đổi thứ tự hiển thị; ảnh upload lưu vào `storage/app/public` (cần `php artisan storage:link`).

## Cấu trúc chính

- `routes/web.php` — 2 route: `GET /` (trang chủ) và `POST /contact` (gửi form liên hệ).
- `app/Http/Controllers/HomeController.php` — đọc toàn bộ nội dung từ database (models: `Project`, `Tool`, `Service`, `ResumeEntry`, `Achievement`, `Setting`).
- `database/seeders/PortfolioSeeder.php` — dữ liệu gốc của site; chạy `php artisan db:seed` để khôi phục.
- `app/Filament/Resources/` — các màn hình CRUD của trang admin.
- `app/Http/Controllers/ContactController.php` + `app/Mail/ContactMessage.php` — xử lý form liên hệ (validate + gửi mail).
- `resources/views/` — Blade views:
  - `layouts/app.blade.php` — layout chung (head, scripts)
  - `partials/` — header, avatar, photoswipe
  - `sections/` — intro, portfolio, about, resume, contact
  - `emails/contact.blade.php` — template email liên hệ
- `public/css`, `public/js`, `public/img`, `public/fonts` — assets của template gốc.
- `source-files/` — mã nguồn gốc các thư viện JS của template (tham khảo, không được serve).

## Giao diện "Sân khấu" (bản xem thử)

- URL: `/stage` — giao diện portfolio mới, dùng chung dữ liệu admin với trang chủ, song ngữ EN/VI, đang `noindex`.
- File: `resources/views/stage/index.blade.php`, `public/css/stage.css`, `public/js/stage.js`.

## Trang chủ (giao diện "Glow")

- URL: `/` — dựng lại theo bố cục và chuyển động của trang nhoclucyfer.topfolio.net. `/glow` chuyển hướng về đây.
- Trang chủ cũ (song ngữ, có biểu mẫu liên hệ) nằm ở `/classic`, gắn `noindex`.
- Dự án, dịch vụ, thành tích, công cụ, ảnh đại diện lấy từ admin; tên, liên hệ, 6 dự án tiêu biểu và danh sách khách hàng sửa trong `config/glow.php`.
- File: `resources/views/glow/` (`index`, `defs` = icon SVG dùng chung), `public/img/glow/` (hình 3D), `public/css/glow.css`, `public/js/glow.js`.

## Trình tạo mã QR (trang ẩn)

- URL: `/qr` — **không** được liên kết ở đâu trong portfolio, chỉ truy cập qua link trực tiếp (có `meta robots noindex`).
- Tạo mã QR hoàn toàn phía client (thư viện `public/js/vendor/qr-code-styling.js`), không gửi dữ liệu về server.
- Hỗ trợ: URL, Văn bản, Email, Điện thoại, SMS, WhatsApp, WiFi, Danh thiếp (vCard), Vị trí, Sự kiện.
- Tùy chỉnh: màu mã/nền (có **nền trong suốt**), kiểu chấm & góc (chọn bằng nút minh họa trực quan), mức sửa lỗi, cỡ xem trước, lề, logo ở giữa, khung + chữ CTA.
- Tải về: **PNG / JPG / WEBP / SVG**, chọn kích thước xuất (512–4096px hoặc tùy chỉnh, mặc định 1920×1920). Khung CTA ghép vào các định dạng ảnh; JPG không có kênh alpha nên nền trong suốt tự chuyển thành trắng.
- Giao diện dùng chung design tokens + dark/light theming với portfolio (`public/css/qr.css` + Phosphor icons từ `plugins.css`).

## Chuẩn hóa bài viết SEO (trang ẩn)

- URL: `/seo` — **không** được liên kết ở đâu trong portfolio, chỉ truy cập qua link trực tiếp (có `meta robots noindex`).
- Xử lý hoàn toàn phía client (`public/js/seo.js`), nội dung bài viết không gửi về server; bản nháp lưu trong `localStorage`.
- **Dọn định dạng:** dán từ Word / Google Docs / Markdown → tự lọc `span`, `style`, `class`, `<o:p>`, script/style; đổi `b/i` thành `strong/em`; đổi dòng “•, -, 1.” thành `ul/ol`; chuẩn hóa khoảng trắng & dấu câu; xóa đoạn rỗng; thêm `rel="noopener"` cho link ngoài; gắn `id` cho heading.
- **Chấm điểm on-page:** 25 mục kiểm tra chia 5 nhóm (tiêu đề & mô tả, từ khóa, cấu trúc, nội dung & đọc hiểu, liên kết & hình ảnh), có điểm tổng 0–100 theo trọng số.
- **Xem trước Google (SERP)** desktop/mobile với cắt chuỗi theo độ rộng pixel thật; đếm ký tự tiêu đề/mô tả theo ngưỡng khuyến nghị.
- **Thống kê:** số từ, phút đọc, mật độ từ khóa, số heading/liên kết/hình ảnh, độ dài câu trung bình, độ dễ đọc, bảng cụm từ nổi bật.
- **Xuất:** HTML sạch (pretty-print), Markdown, thẻ meta (title/description/canonical/OG/Twitter), JSON-LD `BlogPosting`, mục lục `<nav>`, văn bản thuần — sao chép hoặc tải file.
- Giao diện dùng chung design tokens + dark/light theming với portfolio (`public/css/seo.css` + Phosphor icons từ `plugins.css`).

## Cấu hình mail

Mặc định `.env` dùng `MAIL_MAILER=log` (mail ghi vào `storage/logs/laravel.log`). Khi deploy, đổi sang SMTP thật và chỉnh:

- `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`
- `CONTACT_TO` — email nhận tin nhắn từ form liên hệ (mặc định `maixuanloc0101@gmail.com`).

## Lịch sử phiên làm việc

Xem [SESSIONS.md](./SESSIONS.md) để biết chi tiết các thay đổi qua từng phiên.
