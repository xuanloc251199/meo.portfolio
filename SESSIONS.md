# Session Log

Lịch sử các phiên làm việc với dự án.

---

## [2026-12-24] — Dựng lại trang Topfolio thành giao diện "Glow" (`/glow`)

### Mục tiêu
Dựng lại https://nhoclucyfer.topfolio.net/ trong Laravel: giữ bố cục, tỷ lệ, font và chuyển động, dùng dữ liệu thật trong admin.

### Changelog chi tiết theo task

#### Task 1: Dữ liệu và route
- **Thay đổi:**
  - `app/Http/Controllers/HomeController.php` — thêm `glow()`: gom thư mục theo loại dự án, chọn 6 dự án tiêu biểu.
  - `config/glow.php` — tên, liên hệ, ID dự án tiêu biểu, danh sách khách hàng.
  - `routes/web.php` — thêm `GET /glow`.

#### Task 2: Giao diện
- **Thay đổi:**
  - `resources/views/glow/index.blade.php` — 8 phần: mở đầu, giới thiệu, archive, dự án, studio, dịch vụ, con số, liên hệ.
  - `resources/views/glow/defs.blade.php` — icon và logo SVG. (`studio.blade.php` là cảnh SVG cũ, không còn dùng từ Task 4.)
  - `public/css/glow.css`, `public/js/glow.js` — tự chứa, không cần build.
- **Ghi chú:** không chép code hay ảnh của Topfolio (mẫu Blueshift, ảnh dự án mẫu, ảnh chân dung mẫu, ảnh bàn tay và studio). Nội dung mẫu như "Mình là Khôi", Lumi Bank, Sông Hồng được thay bằng dữ liệu thật.

#### Task 3: Khớp hiệu ứng với trang gốc
- **Cách làm:** đo trang gốc bằng `getAnimations()` và computed style khi cuộn, rê, bấm, rồi tự viết lại; không chép code.
- **Thay đổi:**
  - `public/css/glow.css` — easing chung `cubic-bezier(.16, 1, .3, 1)`; đúng thời lượng, độ trễ và biên độ của phần mở đầu và các vòng lặp; lưới sàn chuyển động; lớp hạt nhiễu; hover của nút, thư mục, dịch vụ, quy trình, email, ô liên hệ.
  - `public/js/glow.js` — con trỏ riêng (chấm và vòng đuổi theo), ảnh xem nhanh khi rê hàng dịch vụ, ảnh chân dung nghiêng 3D, parallax sao và mũi tên, khung Studio mở bằng `clip-path`, ảnh dự án mờ chồng, tab chuyên môn đổi khi rê chuột, chép email được cả trên `http://`.
  - `resources/views/glow/index.blade.php` — thêm lớp con trỏ, hạt nhiễu, ảnh xem nhanh; độ trễ hiện dần `--d` từng khối.
- **Cố ý khác bản gốc:** nền mờ sau header khi cuộn (dễ đọc hơn); chế độ giảm chuyển động tắt hết animation và dùng con trỏ thường; hình SVG tự vẽ nên hình dáng khác. Thanh mờ ở mép trên phần mở đầu của bản gốc gần như nằm ngoài khung nhìn nên không dựng.

#### Task 4: Dùng hình 3D gốc của mẫu Blueshift
- **Lý do:** người dùng xác nhận đã xin phép dùng các hình có sẵn; thay cho ghi chú "không chép ảnh" ở Task 2 (chỉ với 9 hình dưới đây).
- **Thay đổi:**
  - `public/img/glow/` — 9 file WebP lấy từ trang Topfolio, thu về cỡ hiển thị: sao, con trỏ, vòng chrome, viên nang, thư mục trước và sau, bàn tay, cảnh studio, con trỏ pixel.
  - `resources/views/glow/index.blade.php` — đổi `svg` sang `img`, giữ `data-depth` và `data-speed`.
  - `public/css/glow.css` — sửa selector `svg` thành `img`; bỏ `.key`, thêm `.touch__hand`; vòng `pulse` canh theo ô kính trong ảnh.
  - `resources/views/glow/defs.blade.php` — xóa 6 symbol và gradient không còn dùng.

#### Task 5: Đưa giao diện Glow lên trang chủ
- `routes/web.php` — `/` dùng `glow()`, `/glow` chuyển hướng 301 về `/`, trang cũ ở `/classic` (gắn `noindex`).
- `resources/views/glow/index.blade.php` — bỏ `noindex`, thêm canonical và thẻ Open Graph.

#### Task 6: Tiếng Anh và biểu mẫu liên hệ cho trang chủ
- `resources/views/glow/index.blade.php`, `lang/vi.json`, `config/glow.php` — chữ đi qua `__()`, nút đổi EN/VI trên thanh điều hướng; khách mới xem tiếng Việt.
- `public/js/glow.js`, `public/css/glow.css` — biểu mẫu `#write`, báo lỗi từng ô; gửi hỏng thì mời gửi qua email với nội dung đã soạn.
- `ContactController` — ở production mà `MAIL_MAILER` là `log`/`array` thì trả 503 thay vì báo đã gửi. `public/js/app.js` (`/classic`) hiện thông báo khi gửi hỏng.
- **Còn lại:** cần cấu hình SMTP trong `.env` trên host để thư đến hộp thư.

#### Task 7: Dùng lại logo mèo và favicon mèo
- `resources/views/partials/cat-path.blade.php` — nét logo mèo, dùng chung cho `/classic` và trang chủ (`#s-cat` thay `#s-face`, màu xanh theo giao diện Glow).
- `resources/views/partials/favicon.blade.php` — favicon, apple-touch-icon và manifest cho mọi trang, gồm cả `/admin`; xóa `icon.svg`.
- `public/img/favicon/` — manifest mang tên Mai Xuân Lộc; `apple-touch-icon.png` có nền trắng vì iOS tô nền trong suốt thành đen. `public/favicon.ico` trước đây là file rỗng.

#### Task 8: Đổi tông trang chủ sang đỏ và vàng gold
- `public/css/glow.css`, `resources/views/glow/` — xanh dương thành đỏ, xanh ngọc thành vàng gold, nền đỏ rượu sẫm, chữ kem; biến `--blue`/`--cyan` đổi tên thành `--red`/`--gold`.
- `public/img/glow/` — 9 hình 3D đổi màu theo; hàm `$art()` gắn phiên bản để trình duyệt tải hình mới. Bản xanh còn trong git (`b317bbb`).

#### Task 9: Đổi favicon mèo sang đỏ vàng
- `public/img/favicon/`, `public/favicon.ico` — thân mèo chuyển từ đỏ sang vàng; icon điện thoại có nền đỏ rượu; màu trong manifest đổi theo.
- `partials/favicon.blade.php` — gắn phiên bản vào đường dẫn icon.

#### Task 10: Gỡ trang `/classic` và `/stage`
- Xóa view, CSS, JS chỉ hai trang này dùng; hai đường dẫn cũ chuyển hướng 301 về `/`. Bản cuối còn trong git ở `ee0c6fd`.
- Giữ `public/img/stage/avatar.webp` (trang chủ đang dùng) và các ảnh trong `public/img/`.

### Vấn đề còn tồn đọng
- Email, số điện thoại và thành phố lấy theo trang Topfolio, đang khác với phần Settings trong admin.
- Chưa có link Behance (`config/glow.php` để trống nên nút tự ẩn).
- `/glow` chỉ có tiếng Việt và đang `noindex`.

### File liên quan
- `config/glow.php`, `resources/views/glow/`, `public/css/glow.css`, `public/js/glow.js`

---

## [2026-12-24] — Giao diện portfolio mới "Sân khấu" (`/stage`)

### Mục tiêu
Dựng giao diện portfolio mới, lấy cảm hứng chung từ một mẫu tối nhiều chuyển động nhưng là thiết kế gốc (tên, màu, hình, bố cục riêng). Trang chủ `/` giữ nguyên để so sánh.

### Changelog chi tiết theo task

#### Task 1: Dữ liệu và route
- **Thay đổi:**
  - `app/Http/Controllers/HomeController.php` — tách `portfolioData()` dùng chung, thêm `stage()`.
  - `routes/web.php` — thêm `GET /stage`.
  - `lang/vi.json` — thêm 16 chuỗi dịch.

#### Task 2: Giao diện
- **Thay đổi:**
  - `resources/views/stage/index.blade.php` — hero đèn sân khấu, bảng dự án (lọc theo loại, xem trước, hộp chi tiết), giới thiệu, dịch vụ, hành trình, công cụ, liên hệ.
  - `public/css/stage.css`, `public/js/stage.js` — độc lập với template cũ, không cần build.
  - `public/img/stage/avatar.webp` — bản nén ~65KB của avatar gốc ~13MB. Nếu đổi avatar trong admin, trang tự dùng ảnh mới.
- **Ghi chú:** font tải từ Google Fonts; có hỗ trợ `prefers-reduced-motion`.

### Vấn đề còn tồn đọng
- `/stage` đang có `noindex`; cần bỏ khi thay trang chủ.

### File liên quan
- `resources/views/stage/index.blade.php`, `public/css/stage.css`, `public/js/stage.js`

---

## [2026-08-21] — Thêm trang chuẩn hóa bài viết SEO (`/seo`)

### Mục tiêu
Dựng một công cụ ẩn thứ hai (sau `/qr`) để định dạng bài viết chuẩn SEO: dọn HTML rác khi dán từ Word/Google Docs, chấm điểm on-page, xem trước SERP và xuất HTML/Markdown/meta/JSON-LD. Toàn bộ xử lý phía client, không gửi nội dung về server.

### Changelog chi tiết theo task

#### Task 1: Route + controller theo đúng khuôn mẫu `/qr`
- **Mô tả:** trang standalone, không link từ nav portfolio, có `meta robots noindex`.
- **Thay đổi:**
  - `app/Http/Controllers/SeoController.php` — controller mỏng chỉ trả view (giống `QrController`).
  - `routes/web.php` — thêm `Route::get('/seo', ...)->name('seo')` kèm ghi chú “unlisted”.

#### Task 2: Giao diện (Blade + CSS)
- **Mô tả:** layout 2 cột — trái là nhập liệu (meta → soạn thảo → xuất), phải là bảng phân tích dính (sticky).
- **Thay đổi:**
  - `resources/views/seo/index.blade.php` — 3 card bên trái (từ khóa & meta / nội dung có toolbar + `contenteditable` + textarea mã nguồn / kết quả xuất có 6 tab); 4 card bên phải (vòng điểm SVG, SERP preview, checklist, thống kê).
  - `public/css/seo.css` — tự chứa hoàn toàn, mắt token `--seo-*` mirror bảng màu portfolio, dark/light qua `[color-scheme]`; chỉ dùng `plugins.css` cho font icon Phosphor. Responsive: 1 cột dưới 1180px, stats 1 cột dưới 640px.
- **Ghi chú:** không dùng `main.css` để tránh layout cố định của template portfolio — cùng lý do như `qr.css`.

#### Task 3: Bộ dọn định dạng (sanitizer + normalizer)
- **Mô tả:** phần lõi của công cụ — biến HTML bẩn thành HTML ngữ nghĩa sạch.
- **Thay đổi:** `public/js/seo.js`
  - `sanitizeHtml()` — whitelist thẻ/thuộc tính, drop `script/style/iframe/…`, unwrap `span/font/o:p`, `b→strong`, `i→em`, container (`div/section/…`) thì unwrap nếu chứa block, còn lại đổi thành `p`; chặn `javascript:` trong `href/src`.
  - `normalizeEditor()` — 6 tùy chọn bật/tắt: chuẩn hóa khoảng trắng & dấu câu, xóa đoạn rỗng, đổi dòng “•/-/1.” thành `ul/ol`, nhận diện Markdown, thêm `rel/target` cho link ngoài, gắn `id` cho heading.
  - `markdownToHtml()` / `htmlToMarkdown()` / `prettyHtml()` — chuyển đổi hai chiều + in đẹp.
- **Ghi chú:** Word giữ bullet dưới dạng **text thường** (`·&nbsp;&nbsp;Item`). Bản đầu cắt marker trên chuỗi `innerHTML` nên trượt (vì `\u00a0` được serialize thành `&nbsp;`). Đã sửa: `stripLeadingMarker()` gọi `li.normalize()` rồi cắt marker trên **text node** đầu tiên.

#### Task 4: Chấm điểm on-page + thống kê
- **Mô tả:** 25 mục kiểm tra chia 5 nhóm, mỗi mục có trọng số; điểm = tổng có trọng số (đạt 1 / cảnh báo 0.5 / lỗi 0).
- **Thay đổi:** `public/js/seo.js` — `analyze()`, `topPhrases()`, `renderScore/renderChecks/renderStats/renderSerp`.
- **Ghi chú:** so khớp từ khóa **không phân biệt dấu và hoa/thường** (`stripDiacritics` + NFD, riêng đ/Đ map tay). SERP cắt chuỗi theo độ rộng pixel thật đo bằng canvas (580px desktop / 430px mobile cho tiêu đề).

#### Task 5: Xuất kết quả
- **Thay đổi:** `public/js/seo.js` — `cleanExportHtml/buildToc/buildMeta/buildSchema/currentOutput`; 6 tab (HTML / Markdown / thẻ meta / JSON-LD `BlogPosting` / mục lục / văn bản thuần), nút sao chép + tải file đặt tên theo slug.
- **Ghi chú:** `buildToc()` gom H3 vào H2 liền trước bằng cấu trúc cây (bản đầu thao tác trực tiếp trên mảng dòng nên vỡ khi bài bắt đầu bằng H3).

#### Task 6: Tài liệu
- **Thay đổi:** `README.md` — thêm mục “Chuẩn hóa bài viết SEO (trang ẩn)” ngay trước mục cấu hình mail.

### Đã kiểm chứng
Chạy `php artisan serve` (cổng 8123) và test trên trình duyệt:
- Dán HTML kiểu Word (`MsoNormal`, `mso-list`, `<o:p>`, `<script>`) → ra HTML sạch, bullet `·` bị cắt, `1.`/`2)` thành `<ol>`, đoạn rỗng biến mất, link ngoài có `rel="noopener noreferrer"`, ảnh thiếu alt bị viền đỏ.
- Import Markdown qua chế độ mã nguồn → heading/đậm/link/code/list/quote đều đúng, heading có `id`.
- Cả 6 tab xuất đều sinh nội dung hợp lệ (kể cả mục lục lồng H3).
- Dark/light toggle, layout 2 cột desktop → 1 cột 375px, không tràn ngang, console không lỗi.

### Vấn đề còn tồn đọng
- Toolbar soạn thảo dùng `document.execCommand` (đã deprecated nhưng còn chạy ở mọi trình duyệt) — nếu sau này hỏng thì phải thay bằng thao tác Range/Selection thủ công.
- Chưa có bảng (`table`) trong toolbar; vẫn giữ nguyên nếu dán vào.
- Độ dễ đọc tính theo độ dài câu trung bình (Flesch không hợp tiếng Việt) — chỉ mang tính tham khảo.

### File liên quan
- `routes/web.php`
- `app/Http/Controllers/SeoController.php`
- `resources/views/seo/index.blade.php`
- `public/css/seo.css`
- `public/js/seo.js`
- `README.md`

---

## [2026-07-13] — Cải tiến trình tạo mã QR (minh họa kiểu, nền trong suốt, nhiều định dạng, size xuất)

### Mục tiêu
Nâng cấp trang `/qr`: chọn kiểu chấm/góc bằng minh họa trực quan thay dropdown, hỗ trợ nền trong suốt, thêm định dạng tải (JPG/WEBP), và chọn kích thước file xuất riêng (mặc định 1920×1920px).

### Changelog chi tiết theo task

#### Task 1: Minh họa trực quan cho các kiểu (swatch picker)
- **Mô tả:** thay 3 dropdown (kiểu chấm / góc ngoài / góc trong) bằng lưới nút swatch, mỗi nút có SVG minh họa đúng hình dạng kiểu đó + nhãn.
- **Thay đổi:**
  - `resources/views/qr/index.blade.php` — block `@php` khai báo mảng shape SVG cho 6 kiểu chấm (tile 3×3), 3 kiểu góc ngoài (vòng stroke), 2 kiểu góc trong (fill); render bằng `@foreach`. SVG dùng `currentColor` nên tự theo theme.
  - `public/css/qr.css` — class `.swatches` (grid auto-fill) + `.swatch` (active dùng gradient accent như `.type-btn`).
  - `public/js/qr.js` — hàm `swatchVal(id)` đọc `data-value` của nút `.is-active`; wiring click cho 3 nhóm; bỏ 3 select cũ khỏi danh sách listener.

#### Task 2: Nền trong suốt
- **Thay đổi:**
  - Blade — checkbox `#qr-transparent` dưới ô màu nền.
  - `qr.js` — `isTransparent()`/`bgColor()` trả `'transparent'` cho `backgroundOptions`; khóa color picker nền khi bật; `updateFrame()` toggle class `is-transparent` và xóa inline background để CSS caro hiện ra.
  - `qr.css` — `.qr-frame.is-transparent` nền caro `conic-gradient`; style disabled cho input color.
- **Ghi chú:** PNG/WEBP/SVG giữ alpha; JPG không có kênh alpha → composite lên nền trắng (đã ghi chú ở hint trên trang).

#### Task 3: Nhiều định dạng tải + chọn size xuất (mặc định 1920×1920)
- **Mô tả:** tách "cỡ xem trước" (slider cũ, đổi nhãn) khỏi "kích thước tải về"; export render lại bằng instance `QRCodeStyling` tạm ở size đích.
- **Thay đổi:**
  - Blade — select `#qr-export-size` (512/1024/**1920 mặc định**/2048/4096/Tùy chỉnh…) + input number `#qr-export-custom` (128–8192, hiện khi chọn Tùy chỉnh); 4 nút tải PNG/JPG/WEBP/SVG.
  - `qr.js` — refactor `render()` dùng chung `buildStyleOptions(size)` (margin + logo margin scale theo tỉ lệ size/preview); `exportRawData(ext)` tạo instance tạm; `downloadRaster(format)` thay `downloadPng()` — composite khung CTA trên canvas rồi `toBlob('image/'+format, 0.92)`, xử lý transparent (clearRect vùng QR khi khung bật; JPG fill trắng); SVG tải qua `getRawData('svg')` ở size xuất. Tên file kèm size: `qr-code-1920.png`.
  - `qr.css` — `.dl-size` row; bỏ rule mobile ép downloads về 1 cột (giữ 2×2).
- **Ghi chú:** thư viện vendor hỗ trợ sẵn `getRawData('png'|'jpeg'|'webp'|'svg')` (canvas `toBlob('image/'+ext)`), không cần nâng cấp vendor.

#### Task 4: Kiểm thử trên browser (php artisan serve, port 8123)
- Đủ 11 swatch render, click đổi kiểu hoạt động, không lỗi console.
- Bật nền trong suốt: color picker khóa, preview hiện caro, pixel canvas alpha = 0.
- Hook `HTMLAnchorElement.click` + `URL.createObjectURL` để bắt blob tải về: PNG 1920×1920 đúng size/tên; WEBP giữ alpha (pixel góc `[0,0,0,0]`); JPG nền trắng (`[255,255,255,255]`); SVG có `width="1920"` + nền `transparent`.
- Khung CTA + size tùy chỉnh 999: canvas xuất 1119×1279 (999 + viền 6%×2 + label 16%), viền đúng màu khung, lòng QR vẫn trong suốt.

### Vấn đề còn tồn đọng
- Screenshot của Browser pane bị timeout trong phiên này (trang vẫn phản hồi JS bình thường) — chưa có ảnh chụp giao diện; các kiểm thử đều bằng DOM/pixel.
- SVG vẫn không kèm khung CTA (giới hạn có chủ đích từ phiên trước).
- `canvas.toBlob('image/webp')` trên Safari cũ sẽ fallback về PNG (tên file vẫn `.webp`).
- Chưa commit.

### File liên quan
- `resources/views/qr/index.blade.php`
- `public/js/qr.js`, `public/css/qr.css`
- `README.md` (mục "Trình tạo mã QR")

---

## [2026-07-09] — Trình tạo mã QR standalone (trang ẩn)

### Mục tiêu
Bổ sung một trang tạo mã QR đầy đủ chức năng như me-qr.com, **không** nằm trong portfolio (không có link ở nav), chỉ truy cập qua URL trực tiếp.

### Changelog chi tiết theo task

#### Task 1: Route + Controller (trang ẩn)
- **Thay đổi:**
  - `routes/web.php` — thêm `GET /qr` → `QrController@index` (có ghi chú rõ: cố ý không liên kết ở nav).
  - `app/Http/Controllers/QrController.php` — chỉ trả về view (toàn bộ xử lý phía client).
  - View có `<meta robots noindex, nofollow>`.

#### Task 2: Thư viện QR (offline)
- **Thay đổi:** tải `qr-code-styling` (UMD, global `QRCodeStyling`) về `public/js/vendor/qr-code-styling.js` (~52KB) — chạy hoàn toàn offline, không phụ thuộc CDN.

#### Task 3: Giao diện standalone
- **Mô tả:** trang HTML riêng, **không** dùng layout portfolio, nhưng đồng bộ design tokens + dark/light theming.
- **Thay đổi:**
  - `resources/views/qr/index.blade.php` — layout 2 cột (nội dung + tùy chỉnh | xem trước), 10 nút chọn loại, form cho từng loại, controls tùy chỉnh, khung xem trước + nút tải.
  - `public/css/qr.css` — CSS tự chứa, mirror token màu (accent/secondary/base…) theo `[color-scheme]`, dùng Phosphor icons từ `plugins.css`.
  - Theme toggle riêng, dùng chung key `localStorage['template.theme']` + attribute `color-scheme` như portfolio (script inline chống FOUC).

#### Task 4: Logic tạo QR (client-side)
- **Thay đổi:** `public/js/qr.js` (vanilla JS, không phụ thuộc app.js):
  - 10 loại nội dung: URL, Text, Email (mailto), Phone (tel), SMS (SMSTO), WhatsApp (wa.me), WiFi (WIFI:), vCard 3.0, Location (geo:), Event (iCalendar VEVENT) — có escape đúng chuẩn cho WiFi/vCard/iCal.
  - Tùy chỉnh: màu mã/nền, kiểu chấm & góc (square/rounded/dots/classy…), mức sửa lỗi L/M/Q/H, kích thước, lề, logo giữa (tự nâng ECC lên H), khung + chữ CTA.
  - Tải về: PNG (ghép khung qua canvas) và SVG (dùng `getRawData`).

#### Task 5: Kiểm thử + review
- **Kiểm thử (browser):** cả 10 encoder ra chuỗi đúng (đã test WiFi có ký tự đặc biệt `My;Net`/`pa,ss:1` → escape đúng; vCard/iCal escape `;`,`,`; ngày iCal `20260801T090000`); PNG+SVG trả Blob hợp lệ; đổi size → canvas đổi kích thước; bật khung → class `has-frame` + CTA; theme toggle lưu localStorage; **không lỗi console**.
- **Review:** chạy workflow review đa tác nhân (ultracode) nhưng 3 agent đều lỗi API 529 Overloaded → tự review ở main loop thay thế.
- **Bug thật đã sửa:** nút "Sự kiện" dùng icon `ph-calendar-dots` không có trong bản Phosphor đang bundle (render trống) → đổi sang `ph-calendar-check`. Đã verify lại: cả 10 icon nút đều có glyph.

### Vấn đề còn tồn đọng
- SVG download không kèm khung CTA (chỉ PNG có) — giới hạn có chủ đích.
- Chưa test upload logo bằng file thật trên browser (code đã kiểm tra tay); chưa test trên nhiều trình duyệt cũ (`color-mix` cần trình duyệt hiện đại).
- **Chi phí phiên tăng vọt** (~$311) chủ yếu do workflow review bị lỗi 529 retry — cần lưu ý khi dùng ultracode.
- Chưa commit.

### File liên quan
- `routes/web.php`, `app/Http/Controllers/QrController.php`
- `resources/views/qr/index.blade.php`
- `public/css/qr.css`, `public/js/qr.js`, `public/js/vendor/qr-code-styling.js`
- `README.md` (mục "Trình tạo mã QR")

---

## [2026-07-07] — Chuyển dữ liệu hardcode sang database + trang admin Filament

### Mục tiêu
Bỏ toàn bộ dữ liệu hardcode trong controller/view, chuyển sang SQLite, và dựng trang quản trị để chỉnh sửa nội dung không cần sửa code.

### Changelog chi tiết theo task

#### Task 1: Database schema + models + seeder
- **Mô tả:** Tạo 6 bảng cho nội dung site và đổ lại toàn bộ dữ liệu cũ.
- **Thay đổi:**
  - `database/migrations/2026_07_07_000001_create_portfolio_tables.php` — bảng `projects`, `tools`, `services`, `resume_entries`, `achievements`, `settings` (key-value).
  - `app/Models/` — `Project`, `Tool`, `Service`, `ResumeEntry`, `Achievement`, `Setting`; accessor `image_url`/`icon_url` hỗ trợ cả ảnh trong `public/img` lẫn ảnh upload trong `storage`.
  - `database/seeders/PortfolioSeeder.php` — seed 30 projects, 11 tools, 5 services, 8 resume entries, 3 achievements, 17 settings (headline, tên, SĐT, email, location, CV, social links…).
  - `database/seeders/DatabaseSeeder.php` — tạo user admin `maixuanloc0101@gmail.com` (mật khẩu `meo-admin-2026`).
  - Ảnh copy từ `public/img/{works,services,icons,avatars}` sang `storage/app/public/` để admin quản lý upload thống nhất; đường dẫn trong DB dạng `works/x.png`.
- **Ghi chú:** DB là SQLite (`database/database.sqlite`). Chạy lại từ đầu: `php artisan migrate:fresh --seed`.

#### Task 2: Frontend đọc từ database
- **Mô tả:** HomeController query models thay vì mảng hardcode; các blade section render bằng vòng lặp/biến settings.
- **Thay đổi:**
  - `app/Http/Controllers/HomeController.php` — truyền `projects, tools, services, education, experience, achievements, settings`.
  - `sections/portfolio.blade.php`, `resume.blade.php` (education/experience/tools), `about.blade.php` (achievements/services/thông tin cá nhân) — loop từ DB.
  - `sections/intro.blade.php`, `contact.blade.php`, `partials/avatar.blade.php`, `partials/header.blade.php` — đọc từ `$settings` (headline, CV, social, phone/email/location, avatar).
  - Settings chứa HTML (`<br>`) render bằng `{!! !!}`: `headline_title`, `logo_caption`, `specialization`, `based_in`.

#### Task 3: Trang admin Filament
- **Mô tả:** Cài `filament/filament` (v4), panel tại `/admin`.
- **Thay đổi:**
  - `app/Providers/Filament/AdminPanelProvider.php` — panel mặc định.
  - `app/Filament/Resources/{Projects,Tools,Services,ResumeEntries,Achievements,Settings}/` — 6 resource CRUD (generate rồi tinh chỉnh): FileUpload cho ảnh (disk `public`, thư mục `works/services/icons`), TagsInput cho tags, Select cho loại resume, bảng có `defaultSort('sort_order')` + kéo-thả `reorderable('sort_order')`.
  - `app/Models/User.php` — implement `FilamentUser` (`canAccessPanel` = true) để đăng nhập được khi deploy production.
- **Ghi chú:** Đăng nhập `/admin` bằng user seed ở Task 1; nên đổi mật khẩu sau lần đăng nhập đầu.

#### Task 4: Kiểm thử
- `GET /` 200 — 30 projects, 11 tools, 3 achievements, 8 resume entries, ảnh trỏ `storage/...`, headline/avatar/email/social render từ settings.
- `GET /admin/login` 200.

#### Task 5: Tags thành danh mục quản lý được (không tự gõ)
- **Mô tả:** Bỏ cột JSON `tags` trên `projects`/`services`, chuyển sang bảng `tags` + pivot nhiều-nhiều; form admin chọn tag từ danh sách.
- **Thay đổi:**
  - `database/migrations/2026_07_07_000002_create_tags_tables.php` — bảng `tags` (name unique), pivot `project_tag`, `service_tag` (cascade delete).
  - `2026_07_07_000001_create_portfolio_tables.php` — bỏ cột json `tags` ở `projects` và `services`.
  - `app/Models/Tag.php` mới; `Project`/`Service` thêm quan hệ `tags()` BelongsToMany, bỏ cast array.
  - `PortfolioSeeder` — helper `syncTags()` tạo tag bằng `firstOrCreate` và attach (seed ra 38 tags).
  - `ProjectForm`/`ServiceForm` — `TagsInput` → `Select->relationship('tags','name')->multiple()->preload()->searchable()`.
  - `app/Filament/Resources/Tags/` — resource CRUD quản lý tags.
  - `portfolio.blade.php`, `about.blade.php` — `{{ $tag }}` → `{{ $tag->name }}`; `HomeController` eager load `with('tags')`.
- **Kiểm thử:** `migrate:fresh --seed` OK; project đầu có tags `Logo Brand, Design`; trang chủ render đủ 79 tag span.

#### Task 6: Dọn tag trùng lặp / sai chính tả
- **Mô tả:** Gộp các tag trùng (khác hoa thường) và sửa lỗi chính tả, còn 35 tags.
- **Thay đổi:**
  - `database/scripts/clean_tags.php` — script gộp tag (chuyển pivot rows sang tag đích, xóa tag nguồn, dọn tag mồ côi); chạy bằng `php artisan tinker database/scripts/clean_tags.php`.
  - Các phép gộp: `Edit video`+`Edit Video`→`Edit Video`; `Recap Event`→`Recap`; `Brand Indentify`→`Brand Identity`; `Event Indentify`→`Event Identity`; `Shoppe`→`Shopee`; `F&b`→`F&B`; `Tiktok Video`→`TikTok Video`; `SM`→`Social Media`; `2D Graphic`→`2D Design`.
  - `PortfolioSeeder` — cập nhật tên tag + sửa typo trong description (`Shoppe`→`Shopee`, `Indentify`→`Identity`) để seed lại vẫn sạch.
- **Kiểm thử:** DB còn 35 tags, trang chủ 200 không còn chuỗi `Indentify`/`Shoppe`.

#### Task 7: Tag chia 2 loại — Định dạng và Hạng mục
- **Mô tả:** Thêm cột `type` cho tags (`format` = Định dạng - loại sản phẩm; `category` = Hạng mục - lĩnh vực), phân loại sẵn 16 format + 19 category.
- **Thay đổi:**
  - Migration `create_tags_tables` — thêm cột `type` (default `category`).
  - `app/Models/Tag.php` — hằng `TYPE_FORMAT`/`TYPE_CATEGORY`, map `TYPE_LABELS`, accessor `type_label`.
  - `PortfolioSeeder::seedTags()` — khai báo type cho toàn bộ 35 tags.
  - Admin `TagForm` — thêm Select "Loại" + unique cho name; `TagsTable` — cột badge "Loại" (xanh dương = Định dạng, xanh lá = Hạng mục) + filter theo loại.
  - `ProjectForm`/`ServiceForm` — dropdown tag hiển thị prefix `[Định dạng]`/`[Hạng mục]`, sắp theo loại rồi tên.
- **Kiểm thử:** `migrate:fresh --seed` OK (16 format / 19 category); trang chủ và `/admin/login` đều 200.

#### Task 8: Tinh gọn bộ tag + fix bị logout khi sửa trong admin
- **Mô tả:** Gộp/đổi tên tag cho gọn (còn 31: 13 Định dạng + 18 Hạng mục); sửa lỗi admin bị đăng xuất giữa chừng khi sửa.
- **Thay đổi:**
  - `PortfolioSeeder` — gộp: `Design`→`2D Design`, `Edit Video`→`Video`, `Foody`→`F&B`, `Ads Poster`+`Brand Poster`→`Poster`; đổi tên: `Logo Brand`→`Logo`, `Brand Menu`→`Menu`, `Profile Design`→`Company Profile`, `Illustrations`→`Illustration`, `Web Develop`→`Web Development`, `App Develop`→`App Development`.
  - `.env` + `.env.example` — `SESSION_DRIVER=database`→`file`, `SESSION_LIFETIME=120`→`720`.
- **Ghi chú:** Nguyên nhân logout: session lưu ở bảng `sessions` trong DB, mỗi lần `migrate:fresh` là mất phiên → Livewire trả 419 → văng ra login. Chuyển sang file driver thì phiên đăng nhập sống sót qua các lần reset DB, lifetime 12h.
- **Kiểm thử:** 31 tags đúng danh sách, không tag lạ; trang chủ + `/admin/login` 200.

#### Task 9: Album ảnh + loại dự án (web/app/UX-UI) + bộ lọc portfolio
- **Mô tả:** Project có thể chứa album nhiều ảnh (mở lightbox); thêm trường loại dự án; portfolio có thanh lọc theo loại, giữ nguyên phong cách giao diện.
- **Thay đổi:**
  - Migration `2026_07_07_000003_add_type_and_images_to_projects.php` — cột `type` (design/photography/video/web/app/uiux) và `images` (json, danh sách ảnh album trong storage).
  - `app/Models/Project.php` — `TYPE_LABELS`, accessor `type_label`, `album_items` (slide PhotoSwipe: ảnh chính + album; ảnh album w/h=0 để client tự đo).
  - `PortfolioSeeder` — gán loại cho 30 project cũ; thêm project #31 "Meo Portfolio Website" (type web, ảnh `img/demo/mockup.webp`, tags Web Development + UI/UX Design).
  - `sections/portfolio.blade.php` — thanh lọc chip (All + các loại đang có) dùng style `rounded-tag tag-outline`, active nền `var(--accent)`; figure thêm `data-type`, `data-album`; ảnh grid thêm `loading="lazy"`.
  - `public/js/gallery-init.js` — viết lại: mỗi card mở PhotoSwipe album riêng (trước đây tất cả card chung 1 gallery); tự đo kích thước ảnh album khi load; logic lọc theo loại + `ScrollTrigger.refresh()`.
  - Admin `ProjectForm` — Select "Loại dự án" + FileUpload nhiều ảnh (kéo thả đổi thứ tự, lưu `works/albums`); `ProjectsTable` — cột badge Loại.
- **Kiểm thử (browser):** lọc Photography còn 7 card hiển thị; bấm card mở PhotoSwipe (`pswp--open`); card web xuất hiện; nút lọc active đúng màu accent (46×34px). Ghi chú: tool chụp screenshot preview bị treo nhưng trang phản hồi bình thường, không lỗi console.

#### Task 10: Bộ lọc thứ hai (Hạng mục) + link Detail cho project web
- **Mô tả:** Portfolio có 2 hàng lọc kết hợp AND: "Loại dự án" và "Hạng mục" (tag type category); project "Meo Portfolio Website" có link Detail (GitHub repo).
- **Thay đổi:**
  - `sections/portfolio.blade.php` — 2 hàng chip có nhãn "Loại dự án"/"Hạng mục" (`data-filter-group="type|tag"`); hàng Hạng mục lấy động các tag category đang dùng bởi project; figure thêm `data-tags` (tên tags).
  - `public/js/gallery-init.js` — filter state `{type, tag}` kết hợp cả 2 nhóm.
  - `PortfolioSeeder` + DB — link project web = https://github.com/xuanloc251199/meo.portfolio.
- **Kiểm thử (browser):** 5 nút loại + 11 nút hạng mục; Photography+F&B = 3 card; Photography = 7; All = 31; card web có nút Detail trỏ GitHub.

### Vấn đề còn tồn đọng
- Mật khẩu admin đang là giá trị seed mặc định — cần đổi.
- Chưa test đăng nhập admin bằng browser thật (chỉ smoke-test HTTP).
- Chưa commit.

### File liên quan
- `database/migrations/2026_07_07_000001_create_portfolio_tables.php`, `database/seeders/PortfolioSeeder.php`
- `app/Models/`, `app/Filament/Resources/`, `app/Providers/Filament/AdminPanelProvider.php`
- `app/Http/Controllers/HomeController.php`, `resources/views/`

---

## [2026-07-07] — Chuyển toàn bộ site tĩnh sang Laravel 12

### Mục tiêu
Chuyển website portfolio từ HTML tĩnh (index.html + mail.php) sang framework Laravel hoàn chỉnh, giữ nguyên 100% giao diện và hành vi.

### Changelog chi tiết theo task

#### Task 1: Dựng khung Laravel 12
- **Mô tả:** Tạo project Laravel mới bằng `composer create-project laravel/laravel` rồi chuyển toàn bộ vào gốc repo.
- **Thay đổi:**
  - Thêm toàn bộ khung Laravel: `app/`, `bootstrap/`, `config/`, `database/`, `routes/`, `resources/`, `storage/`, `tests/`, `artisan`, `composer.json`, `.env`, v.v.
  - `css/`, `fonts/`, `img/`, `js/` — chuyển vào `public/`.
  - `.htaccess` (gốc) — viết lại để rewrite mọi request vào `public/` (phục vụ Apache/Laragon và shared hosting).
  - `.env` — đặt `APP_NAME="Xuan Loc Portfolio"`, thêm `CONTACT_TO`.
- **Ghi chú:** DB dùng SQLite mặc định (`database/database.sqlite`), hiện chưa có model nào cần DB.

#### Task 2: Tách index.html thành Blade views
- **Mô tả:** Chia file `index.html` 1577 dòng thành layout + partials + sections, mọi đường dẫn asset dùng helper `asset()`.
- **Thay đổi:**
  - `resources/views/layouts/app.blade.php` — head, meta (thêm `csrf-token`), scripts.
  - `resources/views/partials/header.blade.php`, `partials/avatar.blade.php`, `partials/photoswipe.blade.php`.
  - `resources/views/sections/intro.blade.php`, `about.blade.php`, `resume.blade.php`, `contact.blade.php` — giữ nguyên HTML gốc.
  - `resources/views/sections/portfolio.blade.php` — render 30 project card bằng vòng lặp `@foreach`.
  - `resources/views/sections/resume.blade.php` — danh sách tools render bằng vòng lặp.
  - `resources/views/home.blade.php` — ghép các section.
  - Xóa `index.html`, `resources/views/welcome.blade.php`.
- **Ghi chú:** Dữ liệu 30 project + 11 tool được đưa vào `HomeController` — thêm project mới chỉ cần thêm phần tử mảng, không sửa HTML.

#### Task 3: Chuyển mail.php sang Controller + Mailable
- **Mô tả:** Thay script `mail.php` cũ (dùng `mail()` thô, cho phép client tự quyết định email người nhận — lỗ hổng bảo mật) bằng luồng Laravel chuẩn.
- **Thay đổi:**
  - `routes/web.php` — `GET /` → `HomeController@index`, `POST /contact` → `ContactController@send`.
  - `app/Http/Controllers/ContactController.php` — validate (name, company, email, phone, message) và gửi mail.
  - `app/Mail/ContactMessage.php` + `resources/views/emails/contact.blade.php` — email dạng bảng như bản cũ, `Reply-To` là email người gửi.
  - `config/portfolio.php` — key `contact_to` đọc từ env `CONTACT_TO`; người nhận cố định phía server, bỏ các hidden field `admin_email`/`project_name`/`form_subject`.
  - `resources/views/sections/contact.blade.php` — form thêm `@csrf`, `action="{{ route('contact.send') }}"`, đổi tên field sang chữ thường.
  - `public/js/app.js` — AJAX submit đổi từ `url: "mail.php"` sang `url: th.attr("action")` (token CSRF được serialize kèm form).
  - Xóa `mail.php`.
- **Ghi chú:** Mặc định `MAIL_MAILER=log` — mail ghi vào `storage/logs/laravel.log`; khi deploy cần cấu hình SMTP thật.

#### Task 4: Kiểm thử
- **Mô tả:** Chạy `php artisan serve` và smoke-test.
- **Kết quả:**
  - `GET /` trả 200, đủ 30 gallery item + 11 tool item, có csrf-token.
  - `POST /contact` với token hợp lệ trả `{"ok":true}`, mail xuất hiện trong log với đúng subject/reply-to/nội dung.

### Vấn đề còn tồn đọng
- Chưa cấu hình SMTP thật (đang dùng log driver).
- `source-files/` giữ nguyên ở gốc repo làm tài liệu tham khảo; có thể xóa nếu không cần.
- Chưa commit — toàn bộ thay đổi đang ở working tree.

### File liên quan
- `routes/web.php`
- `app/Http/Controllers/HomeController.php`
- `app/Http/Controllers/ContactController.php`
- `app/Mail/ContactMessage.php`
- `resources/views/` (toàn bộ)
- `config/portfolio.php`
- `public/js/app.js`
- `.htaccess`, `.env.example`
