<!DOCTYPE html>
<html lang="vi" dir="ltr">
<head>
  <meta charset="UTF-8">
  <title>Chuẩn hóa bài viết SEO — Xuan Loc</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <meta name="description" content="Công cụ định dạng bài viết chuẩn SEO: dọn HTML dán từ Word/Google Docs, chấm điểm on-page, xem trước Google, xuất HTML/Markdown/thẻ meta/JSON-LD.">
  @include('partials.favicon')
  <!-- Phosphor icon font lives in plugins.css -->
  <link rel="stylesheet" href="{{ asset('css/plugins.css') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter+Tight:wght@800;900&family=JetBrains+Mono:wght@500;600;700&display=swap">
  <link rel="stylesheet" href="{{ asset('css/seo.css') }}?v={{ filemtime(public_path('css/seo.css')) }}">
  <script>
    // Apply saved theme before paint to avoid a flash (same key as the portfolio).
    (function () {
      var saved = localStorage.getItem('template.theme');
      var theme = saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
      document.documentElement.setAttribute('color-scheme', theme);
    })();
  </script>
</head>
<body class="seop-body">
  <div class="seop">

    <header class="seop__header">
      <a class="seop__home" href="{{ route('home') }}" aria-label="Xuan Loc, về trang chủ">
        <svg viewBox="0 0 85 85" aria-hidden="true">
          <defs><linearGradient id="g-cat" gradientUnits="userSpaceOnUse" x1="10" y1="75" x2="75" y2="10"><stop class="seop__cat-1" offset="0"/><stop class="seop__cat-2" offset="1"/></linearGradient></defs>
          <g fill="url(#g-cat)">@include('partials.cat-path')</g>
        </svg>
        <span>{{ config('glow.mark.0') }}<em>//</em>{{ config('glow.mark.1') }}</span>
      </a>
      <div class="seop__tools">
        <button id="seo-reset" class="seop__icon-btn" type="button" title="Xóa toàn bộ và bắt đầu lại" aria-label="Xóa toàn bộ">
          <i class="ph-bold ph-trash"></i>
        </button>
        <button id="seo-theme" class="seop__icon-btn" type="button" aria-label="Đổi giao diện sáng/tối">
          <i class="ph-bold ph-moon-stars"></i>
        </button>
      </div>
    </header>

    <div class="seop__intro">
      <h1>Chuẩn hóa bài viết SEO</h1>
      <p>dọn định dạng · chấm điểm on-page · xuất HTML / Markdown / meta / schema</p>
    </div>

    <main class="seop__main">

      <!-- LEFT: input -->
      <div class="seop__left">

        <!-- Step 1: SEO meta -->
        <section class="card">
          <h2 class="card__title"><span class="step">1</span> Từ khóa &amp; thẻ meta</h2>

          <div class="fields">
            <div class="grid2">
              <div class="field">
                <label for="seo-keyword">Từ khóa chính (focus keyword)</label>
                <input class="input" type="text" id="seo-keyword" placeholder="vd: thiết kế website chuẩn SEO">
              </div>
              <div class="field">
                <label for="seo-keywords-2">Từ khóa phụ <span class="counter">cách nhau bởi dấu phẩy</span></label>
                <input class="input" type="text" id="seo-keywords-2" placeholder="vd: seo on-page, tối ưu nội dung">
              </div>
            </div>

            <div class="field">
              <label for="seo-title">Tiêu đề SEO (meta title)
                <span class="counter" id="seo-title-count">0 ký tự · 0 px</span>
              </label>
              <div class="input-group">
                <input class="input" type="text" id="seo-title" placeholder="Tiêu đề hiển thị trên Google (50–60 ký tự)">
                <button class="btn btn--sm" type="button" id="seo-title-from-h1" title="Lấy từ thẻ H1 trong bài viết">
                  <i class="ph-bold ph-arrow-down-left"></i> Từ H1
                </button>
              </div>
            </div>

            <div class="field">
              <label for="seo-desc">Mô tả meta (meta description)
                <span class="counter" id="seo-desc-count">0 ký tự</span>
              </label>
              <textarea class="textarea" id="seo-desc" placeholder="Đoạn mô tả hiển thị dưới tiêu đề trên Google (120–160 ký tự), nên chứa từ khóa chính."></textarea>
            </div>

            <div class="grid2">
              <div class="field">
                <label for="seo-slug">Đường dẫn (slug)</label>
                <div class="input-group">
                  <input class="input" type="text" id="seo-slug" placeholder="duong-dan-bai-viet">
                  <button class="btn btn--sm" type="button" id="seo-slug-gen" title="Tạo slug từ tiêu đề">
                    <i class="ph-bold ph-magic-wand"></i> Tạo
                  </button>
                </div>
              </div>
              <div class="field">
                <label for="seo-domain">Tên miền / URL gốc</label>
                <input class="input" type="text" id="seo-domain" placeholder="https://example.com" value="{{ url('/') }}">
              </div>
            </div>

            <div class="grid3">
              <div class="field">
                <label for="seo-site">Tên website</label>
                <input class="input" type="text" id="seo-site" placeholder="Tên site / thương hiệu">
              </div>
              <div class="field">
                <label for="seo-author">Tác giả</label>
                <input class="input" type="text" id="seo-author" placeholder="Tên tác giả">
              </div>
              <div class="field">
                <label for="seo-date">Ngày xuất bản</label>
                <input class="input" type="date" id="seo-date">
              </div>
            </div>

            <div class="field">
              <label for="seo-image">Ảnh đại diện (URL) <span class="counter">dùng cho Open Graph &amp; schema</span></label>
              <input class="input" type="url" id="seo-image" placeholder="https://example.com/anh-bai-viet.jpg">
            </div>
          </div>
        </section>

        <!-- Step 2: content -->
        <section class="card">
          <h2 class="card__title"><span class="step">2</span> Nội dung bài viết</h2>

          <div class="toolbar" id="seo-toolbar">
            <button class="tb" type="button" data-block="h1" title="Tiêu đề cấp 1">H1</button>
            <button class="tb" type="button" data-block="h2" title="Tiêu đề cấp 2">H2</button>
            <button class="tb" type="button" data-block="h3" title="Tiêu đề cấp 3">H3</button>
            <button class="tb" type="button" data-block="h4" title="Tiêu đề cấp 4">H4</button>
            <button class="tb" type="button" data-block="p" title="Đoạn văn thường">¶</button>
            <span class="toolbar__sep"></span>
            <button class="tb" type="button" data-cmd="bold" title="In đậm (Ctrl+B)"><i class="ph-bold ph-text-b"></i></button>
            <button class="tb" type="button" data-cmd="italic" title="In nghiêng (Ctrl+I)"><i class="ph-bold ph-text-italic"></i></button>
            <button class="tb" type="button" data-cmd="insertUnorderedList" title="Danh sách gạch đầu dòng"><i class="ph-bold ph-list-bullets"></i></button>
            <button class="tb" type="button" data-cmd="insertOrderedList" title="Danh sách đánh số"><i class="ph-bold ph-list-numbers"></i></button>
            <button class="tb" type="button" data-block="blockquote" title="Trích dẫn"><i class="ph-bold ph-quotes"></i></button>
            <span class="toolbar__sep"></span>
            <button class="tb" type="button" data-action="link" title="Chèn liên kết"><i class="ph-bold ph-link-simple"></i></button>
            <button class="tb" type="button" data-action="unlink" title="Bỏ liên kết"><i class="ph-bold ph-link-break"></i></button>
            <button class="tb" type="button" data-action="image" title="Chèn ảnh (có alt)"><i class="ph-bold ph-image"></i></button>
            <button class="tb" type="button" data-action="hr" title="Đường kẻ ngang"><i class="ph-bold ph-minus"></i></button>
            <span class="toolbar__sep"></span>
            <button class="tb" type="button" data-action="clear-format" title="Xóa định dạng của phần đang chọn"><i class="ph-bold ph-eraser"></i></button>
            <button class="tb" type="button" data-action="import" title="Dán / nhập HTML hoặc Markdown"><i class="ph-bold ph-clipboard-text"></i></button>
          </div>

          <div class="editor"
               id="seo-editor"
               contenteditable="true"
               spellcheck="true"
               data-placeholder="Dán bài viết từ Word / Google Docs / Markdown vào đây — định dạng thừa sẽ được dọn tự động."></div>

          <textarea class="textarea" id="seo-source" hidden spellcheck="false"
                    style="min-height:42rem;border-radius:0 0 1.4rem 1.4rem;font-family:var(--seo-mono);font-size:1.35rem"
                    placeholder="Dán HTML hoặc Markdown vào đây, rồi bấm lại nút mã nguồn để chuyển thành bài viết đã dọn."></textarea>

          <div class="editor-meta">
            <span>Số từ: <b id="seo-m-words">0</b></span>
            <span>Ký tự: <b id="seo-m-chars">0</b></span>
            <span>Đoạn: <b id="seo-m-paras">0</b></span>
            <span>Thời gian đọc: <b id="seo-m-read">0 phút</b></span>
          </div>

          <div class="opts">
            <label class="check"><input type="checkbox" id="opt-spaces" checked> Chuẩn hóa khoảng trắng &amp; dấu câu</label>
            <label class="check"><input type="checkbox" id="opt-empty" checked> Xóa đoạn rỗng</label>
            <label class="check"><input type="checkbox" id="opt-lists" checked> Đổi dòng “•, -, 1.” thành danh sách</label>
            <label class="check"><input type="checkbox" id="opt-md" checked> Nhận diện cú pháp Markdown (##, **…**)</label>
            <label class="check"><input type="checkbox" id="opt-rel" checked> Thêm rel/target cho link ngoài</label>
            <label class="check"><input type="checkbox" id="opt-ids" checked> Gắn id cho heading (dùng cho mục lục)</label>
          </div>

          <div class="btn-row">
            <button class="btn btn--primary" type="button" id="seo-normalize">
              <i class="ph-bold ph-broom"></i> Chuẩn hóa bài viết
            </button>
            <button class="btn" type="button" id="seo-strip">
              <i class="ph-bold ph-eraser"></i> Dọn sạch HTML rác
            </button>
            <button class="btn" type="button" id="seo-toc-insert">
              <i class="ph-bold ph-list-dashes"></i> Chèn mục lục
            </button>
            <button class="btn" type="button" id="seo-sample">
              <i class="ph-bold ph-file-text"></i> Bài viết mẫu
            </button>
          </div>
        </section>

        <!-- Step 3: export -->
        <section class="card">
          <h2 class="card__title"><span class="step">3</span> Kết quả xuất</h2>

          <div class="tabs" id="seo-tabs">
            <button class="tab is-active" type="button" data-out="html">HTML sạch</button>
            <button class="tab" type="button" data-out="markdown">Markdown</button>
            <button class="tab" type="button" data-out="meta">Thẻ meta</button>
            <button class="tab" type="button" data-out="schema">JSON-LD schema</button>
            <button class="tab" type="button" data-out="toc">Mục lục</button>
            <button class="tab" type="button" data-out="text">Văn bản thuần</button>
          </div>

          <pre class="output" id="seo-output"></pre>

          <div class="btn-row" style="margin-top:1.6rem">
            <button class="btn btn--primary" type="button" id="seo-copy"><i class="ph-bold ph-copy"></i> Sao chép</button>
            <button class="btn" type="button" id="seo-download"><i class="ph-bold ph-download-simple"></i> Tải file</button>
          </div>

          <p class="hint">Mọi xử lý diễn ra ngay trên trình duyệt — nội dung bài viết không được gửi đi đâu cả.
            Bản nháp được lưu tạm trong <code>localStorage</code> của máy bạn.</p>
        </section>
      </div>

      <!-- RIGHT: analysis -->
      <aside class="seop__right">

        <section class="card">
          <div class="score">
            <div class="score__ring">
              <svg viewBox="0 0 100 100" aria-hidden="true">
                <circle class="score__track" cx="50" cy="50" r="43"></circle>
                <circle class="score__bar" id="seo-score-bar" cx="50" cy="50" r="43"
                        stroke-dasharray="270.2" stroke-dashoffset="270.2"></circle>
              </svg>
              <div class="score__num" id="seo-score-num">0</div>
            </div>
            <div>
              <p class="score__label" id="seo-score-label">Chưa có nội dung</p>
              <p class="score__sub" id="seo-score-sub">Nhập từ khóa và bài viết để bắt đầu chấm điểm.</p>
              <div class="score__pills" id="seo-score-pills"></div>
            </div>
          </div>
        </section>

        <section class="card">
          <h2 class="card__title">
            <i class="ph-bold ph-google-logo"></i> Xem trước Google
            <span class="spacer"></span>
            <span class="seg" id="seo-serp-mode">
              <button type="button" class="is-active" data-mode="desktop">Máy tính</button>
              <button type="button" data-mode="mobile">Điện thoại</button>
            </span>
          </h2>
          <div class="serp" id="seo-serp">
            <div class="serp__site">
              <span class="serp__fav"><i class="ph-bold ph-globe-simple"></i></span>
              <span>
                <span class="serp__name" id="serp-name">Tên website</span>
                <span class="serp__url" id="serp-url">https://example.com</span>
              </span>
            </div>
            <h3 class="serp__title" id="serp-title">Tiêu đề SEO của bạn hiển thị ở đây</h3>
            <p class="serp__desc"><span class="serp__date" id="serp-date"></span><span id="serp-desc">Mô tả meta sẽ hiển thị ở đây. Viết 120–160 ký tự, chứa từ khóa chính và một lời mời hành động.</span></p>
          </div>
          <p class="hint">Google có thể tự viết lại tiêu đề/mô tả; đây chỉ là ước lượng theo độ rộng pixel.</p>
        </section>

        <section class="card">
          <h2 class="card__title"><i class="ph-bold ph-checks"></i> Danh sách kiểm tra</h2>
          <div class="checks" id="seo-checks"></div>
        </section>

        <section class="card">
          <h2 class="card__title"><i class="ph-bold ph-chart-bar"></i> Thống kê</h2>
          <div class="stats">
            <div class="stat"><b id="st-words">0</b><span>Số từ</span></div>
            <div class="stat"><b id="st-read">0</b><span>Phút đọc</span></div>
            <div class="stat"><b id="st-density">0%</b><span>Mật độ từ khóa</span></div>
            <div class="stat"><b id="st-headings">0</b><span>Thẻ heading</span></div>
            <div class="stat"><b id="st-links">0</b><span>Liên kết</span></div>
            <div class="stat"><b id="st-images">0</b><span>Hình ảnh</span></div>
            <div class="stat"><b id="st-sentence">0</b><span>Từ / câu (TB)</span></div>
            <div class="stat"><b id="st-read-level">—</b><span>Độ dễ đọc</span></div>
          </div>
          <table class="kwtable">
            <thead><tr><th>Cụm từ nổi bật</th><th>Lần</th></tr></thead>
            <tbody id="seo-kwtable"></tbody>
          </table>
        </section>

      </aside>

    </main>
  </div>

  <div class="toast" id="seo-toast"></div>

  <script src="{{ asset('js/seo.js') }}"></script>
</body>
</html>
