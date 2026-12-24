@php
  $s = fn (string $key, string $default = '') => $settings[$key] ?? $default;
  $avatar = $s('avatar_image', 'avatars/avatar.png');
  $avatarUrl = $avatar === 'avatars/avatar.png' ? asset('img/stage/avatar.webp') : asset('storage/'.$avatar);
  $isLink = fn (?string $url) => filled($url) && ! str_starts_with($url, '#');
  $facebook = $s('facebook_url');
  $instagram = $s('instagram_url');
  $year = date('Y');

  // Tách tiêu đề thành từng chữ cái để hiện lần lượt; trình đọc màn hình đọc aria-label.
  // $from: số thứ tự chữ đầu tiên, để các đoạn trong cùng tiêu đề chạy nối tiếp nhau.
  $split = function (string $text, string $class = '', int $from = 0) {
      $i = $from;
      return collect(explode(' ', $text))->map(function ($word) use ($class, &$i) {
          $letters = '';
          foreach (mb_str_split($word) as $c) {
              $letters .= '<i style="--i:'.$i++.'">'.e($c).'</i>';
          }
          return '<span class="w '.$class.'" aria-hidden="true">'.$letters.'</span>';
      })->join(' ');
  };

  $nav = ['top' => 'Trang chủ', 'about' => 'Giới thiệu', 'archive' => 'Archive', 'work' => 'Dự án', 'studio' => 'Studio', 'contact' => 'Liên hệ'];
  $icons = ['camera', 'pen', 'play', 'screen', 'spark'];
  $folderNames = ['design' => 'Design & Brand', 'photography' => 'Photography', 'video' => 'Video', 'web' => 'Web / UI', 'app' => 'App', 'uiux' => 'UI / UX'];
  $tints = ['#1257ff', '#6b4dff', '#0a7bff', '#12b5d8', '#4a3dff', '#1257ff'];
  $n = fn (int $i) => str_pad((string) $i, 2, '0', STR_PAD_LEFT);
  $total = $featured->count();
@endphp
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $me['name'] }} — {{ $me['role'] }}</title>
  <meta name="description" content="{{ $me['name'] }} — {{ $me['intro'] }}">
  <link rel="canonical" href="{{ route('home') }}">
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ route('home') }}">
  <meta property="og:title" content="{{ $me['name'] }} — {{ $me['role'] }}">
  <meta property="og:description" content="{{ $me['intro'] }}">
  <meta property="og:image" content="{{ asset('img/og-image.jpg') }}">
  <meta name="theme-color" content="#060b22">
  <link rel="icon" href="{{ asset('img/favicon/favicon.ico') }}" sizes="any">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600&family=Inter+Tight:wght@700;800;900&family=JetBrains+Mono:wght@500;600&family=VT323&display=swap">
  <link rel="stylesheet" href="{{ asset('css/glow.css') }}?v={{ filemtime(public_path('css/glow.css')) }}">
  <script>document.documentElement.classList.add('js')</script>
</head>
<body>
  @include('glow.defs')
  <a class="skip" href="#about">Bỏ qua phần mở đầu</a>
  <div class="progress" aria-hidden="true"></div>
  <div class="grain" aria-hidden="true"></div>
  <div class="cur off" aria-hidden="true"></div>
  <div class="ring off" aria-hidden="true"><span>XEM</span></div>
  <div class="peek" aria-hidden="true">@foreach ($services as $service)@if ($shot = $featured->values()->get($loop->index % max(1, $total)))<img src="{{ $shot->image_url }}" alt="" loading="lazy">@endif @endforeach</div>

  <header class="nav">
    <a class="logo" href="#top" aria-label="{{ $me['name'] }}, về đầu trang"><svg><use href="#s-face"/></svg><b>{{ $me['mark'][0] }}<em>//</em>{{ $me['mark'][1] }}</b></a>
    <nav id="menu" aria-label="Menu chính">
      <ul>
        @foreach ($nav as $id => $label)
          <li><a href="#{{ $id }}"><small>{{ $n($loop->iteration) }}</small>{{ $label }}</a></li>
        @endforeach
      </ul>
    </nav>
    <div class="nav__status"><span>{{ $me['city'] }}</span><span class="live">{{ $me['status'] }}</span></div>
    <button class="burger" type="button" aria-controls="menu" aria-expanded="false" aria-label="Mở menu"><i></i><i></i><i></i></button>
  </header>

  <main>
    <section class="hero" id="top">
      <div class="hero__bg" aria-hidden="true"><i class="glow"></i><i class="violet"></i><i class="cyan"></i><i class="beam"></i><i class="grid"></i><i class="square" data-depth style="--depth:49"></i><i class="letter" data-depth style="--depth:58">X</i></div>
      <p class="meta meta--l">[ 01 ] Portfolio <b>{{ $year }}</b><br>{{ $me['role'] }}</p>
      <p class="meta meta--r">{{ $me['coords'] }}<br>Ver. <b>Glow//{{ $year }}</b> — {{ $achievements->firstWhere('label', 'Years of experience')?->number ?? '' }} năm kinh nghiệm</p>
      <h1 aria-label="Design beyond the screen.">
        <span class="row row--1">{!! $split('Design', 'chrome') !!}</span>
        <span class="row row--2">
          <span class="who" aria-hidden="true"><svg><use href="#s-face"/></svg><span>{{ $me['name'] }}<em>{{ $me['role'] }}</em></span></span>
          <span class="pill" aria-hidden="true">beyond</span>
        </span>
        <span class="row row--3"><img class="pixel" src="{{ asset('img/glow/pixel-cursor.webp') }}" alt="" width="400" height="400" aria-hidden="true">{!! $split('The', 'chrome') !!} {!! $split('screen', 'chrome', 4) !!}<span class="dot" style="--i:10" aria-hidden="true">.</span></span>
      </h1>
      <div class="obj obj--star" data-depth style="--depth:16" aria-hidden="true"><img src="{{ asset('img/glow/glass-star.webp') }}" alt="" width="400" height="400"></div>
      <div class="obj obj--cursor" data-depth style="--depth:22" aria-hidden="true"><img src="{{ asset('img/glow/glass-cursor.webp') }}" alt="" width="460" height="460"></div>
      <div class="obj obj--ring" data-depth style="--depth:32" aria-hidden="true"><img src="{{ asset('img/glow/chrome-liquid.webp') }}" alt="" width="640" height="640"></div>
      <div class="hero__cta">
        <p><b>{{ $me['name'] }}</b> — {{ $me['intro'] }}</p>
        <div><a class="btn btn--blue" href="#work">Xem dự án <svg><use href="#i-arrow"/></svg></a><a class="btn" href="#contact">Liên hệ</a></div>
      </div>
      <div class="hero__foot">
        <ul>@foreach ($services as $service)<li>{{ $service->title }}</li>@endforeach</ul>
        <a href="#about">Cuộn xuống</a>
      </div>
    </section>

    <section class="about" id="about">
      <div class="wrap about__grid">
        <div class="frame reveal reveal--left">
          <div class="portrait"><img src="{{ $avatarUrl }}" alt="Chân dung {{ $me['name'] }}" width="1000" height="1000" loading="lazy">
            <span class="tag tag--tl">{{ $me['name'] }}<b>● Rec</b></span><span class="tag tag--br">{{ $me['city'] }} — {{ $year }}</span></div>
          <img class="frame__star" src="{{ asset('img/glow/glass-star.webp') }}" alt="" width="400" height="400" loading="lazy" data-speed="-.12" aria-hidden="true">
          <img class="frame__cursor" src="{{ asset('img/glow/glass-cursor.webp') }}" alt="" width="460" height="460" loading="lazy" data-speed=".18" aria-hidden="true">
        </div>
        <div>
          <p class="eyebrow reveal">[ 02 ] Giới thiệu — <b>About</b></p>
          <h2 class="split" aria-label="I design brands that glow — on every screen.">{!! $split('I design brands that') !!} {!! $split('glow', 'is-glow', 17) !!} {!! $split('— on every screen.', '', 21) !!}</h2>
          <p class="lead reveal" style="--d:2">{{ $s('about_text') }}</p>
          <div class="tabs reveal" style="--d:3" role="tablist" aria-label="Chuyên môn">
            @foreach ($services as $service)
              <button type="button" role="tab" id="tab-{{ $loop->index }}" aria-controls="tabpanel" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? 0 : -1 }}" aria-label="{{ $service->tr('title') }}" data-title="{{ $service->tr('title') }}" data-text="{{ $service->tr('description') }}"><span aria-hidden="true">{{ $service->title }}</span><svg aria-hidden="true"><use href="#i-{{ $icons[$loop->index % 5] }}"/></svg></button>
            @endforeach
          </div>
          <div class="panel reveal" style="--d:4" id="tabpanel" role="tabpanel" aria-labelledby="tab-0"><b>{{ $services->first()?->tr('title') }}</b><p>{{ $services->first()?->tr('description') }}</p></div>
          <dl class="stats reveal" style="--d:5">
            @foreach ($achievements as $a)<div><dd data-count>{{ $a->number }}</dd><dt>{{ $a->tr('label') }}</dt></div>@endforeach
          </dl>
        </div>
      </div>
    </section>

    <section class="archive" id="archive">
      <div class="archive__bg" aria-hidden="true"><i></i><i></i><i></i></div>
      <div class="wrap">
        <p class="eyebrow reveal">[ 03 ] Digital archive</p>
        <h2 class="split" aria-label="Archive">{!! $split('Archive//', 'chrome') !!}</h2>
        <p class="path reveal" style="--d:2">C:/{{ $me['mark'][1] }}/ARCHIVE · <b>{{ $folders->count() }} thư mục</b> · {{ $folders->flatten()->count() }} dự án · bấm vào một thư mục để mở</p>
        <div class="folders" role="tablist" aria-label="Thư mục dự án">
          @foreach ($folders as $type => $items)
            <button type="button" class="folder reveal" style="--d:{{ $loop->index }}" role="tab" id="folder-{{ $type }}" aria-controls="files-{{ $type }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? 0 : -1 }}">
              <img class="folder__back" src="{{ asset('img/glow/folder-back.webp') }}" alt="" width="800" height="667" loading="lazy" aria-hidden="true">
              <span class="folder__cards" aria-hidden="true">
                <span class="card card--id"><small>Designer</small><b>{{ $me['name'] }}</b><small>Folder</small><b>{{ $folderNames[$type] ?? $type }}</b></span>
                @foreach ([$items->get(1) ?? $items->first(), $items->first()] as $p)<img class="card" src="{{ $p->image_url }}" alt="" loading="lazy">@endforeach
              </span>
              <img class="folder__front" src="{{ asset('img/glow/folder-front.webp') }}" alt="" width="800" height="667" loading="lazy" aria-hidden="true">
              <span class="folder__label"><i>{{ $n($loop->iteration) }}</i><span><b>{{ $folderNames[$type] ?? $type }}</b><small>{{ $items->count() }} dự án</small></span></span>
            </button>
          @endforeach
        </div>
        @foreach ($folders as $type => $items)
          <div class="files reveal" id="files-{{ $type }}" role="tabpanel" aria-labelledby="folder-{{ $type }}" @if (! $loop->first) hidden @endif>
            <p class="files__bar"><i></i><i></i><i></i><span>C:/ARCHIVE/<b>{{ $n($loop->iteration) }}_{{ Str::upper(Str::slug($folderNames[$type] ?? $type)) }}</b></span></p>
            <ul>
              @foreach ($items as $p)
                <li style="--i:{{ min($loop->index, 12) }}"><a @if ($isLink($p->link)) href="{{ $p->link }}" target="_blank" rel="noopener" @endif><i></i><b>{{ $p->tr('title') }}</b><span>{{ $p->tags->pluck('name')->join(' · ') }}</span><span>{{ __($p->type_label) }}</span><em aria-hidden="true">↗</em></a></li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </div>
    </section>

    <section class="work" id="work">
      <div class="wrap">
        <p class="eyebrow reveal">[ 04 ] Dự án tiêu biểu — <b>{{ $n($total) }}</b></p>
        <h2 class="split" aria-label="Selected works.">{!! $split('Selected works.', 'chrome') !!}</h2>
        <p class="work__intro reveal" style="--d:2">{{ $total }} dự án chọn từ kho {{ $projects->count() }} dự án, trải đều các mảng thiết kế, hình ảnh, video và web.</p>
        <div class="show">
          <div class="show__stage" aria-hidden="true">
            <div class="show__frame">
              <i class="show__halo"></i>
              <div class="show__screen">
                @foreach ($featured as $p)<img src="{{ $p->image_url }}" alt="" loading="lazy" data-tint="{{ $tints[$loop->index] }}" class="{{ $loop->first ? 'on' : '' }}">@endforeach
                <span class="show__cap">01 / {{ $n($total) }} — {{ $featured->first()?->type_label }}</span>
              </div>
            </div>
          </div>
          <ol>
            @foreach ($featured as $p)
              <li class="item {{ $loop->first ? 'on' : '' }}" data-cap="{{ $n($loop->iteration) }} / {{ $n($total) }} — {{ $p->type_label }}">
                <img class="item__img" src="{{ $p->image_url }}" alt="{{ $p->tr('title') }}" loading="lazy">
                <p class="item__no"><b>{{ $n($loop->iteration) }}</b> / {{ $n($total) }}</p>
                <h3>{{ $p->tr('title') }}</h3>
                <p class="item__type">{{ $p->tags->pluck('name')->join(' · ') }}</p>
                <p class="item__text">{{ $p->tr('description') }}</p>
                <dl>
                  <div><dt>Mảng</dt><dd>{{ __($p->type_label) }}</dd></div>
                  <div><dt>Định dạng</dt><dd>{{ $p->tags->first()?->name ?? '—' }}</dd></div>
                  <div><dt>Lưu tại</dt><dd>{{ str_contains((string) $p->link, 'github.com') ? 'GitHub' : ($isLink($p->link) ? 'Google Drive' : 'Portfolio') }}</dd></div>
                </dl>
                <ul class="chips">@foreach ($p->tags as $tag)<li>{{ $tag->name }}</li>@endforeach</ul>
                @if ($isLink($p->link))<a class="btn btn--pill" href="{{ $p->link }}" target="_blank" rel="noopener">Xem chi tiết dự án <i aria-hidden="true">↗</i></a>@endif
              </li>
            @endforeach
          </ol>
        </div>
      </div>
    </section>

    <section class="studio" id="studio">
      <div class="studio__box">
        <img class="studio__scene" src="{{ asset('img/glow/studio-workspace.webp') }}" alt="" width="1536" height="1024" loading="lazy" aria-hidden="true">
        <div class="studio__title">
          <p>[ 05 ] Bên trong studio</p>
          <h2>Next<br>Project.</h2>
          <ul>@foreach ($services as $service)<li><svg aria-hidden="true"><use href="#i-check"/></svg>{{ $service->tr('title') }}</li>@endforeach</ul>
        </div>
        <p class="note note--1 reveal" style="--d:2"><b>Đèn bàn</b>Còn sáng là còn đang làm</p>
        <p class="note note--2 reveal" style="--d:3"><b>Laptop</b>{{ $tools->take(4)->pluck('name')->join(' · ') }}</p>
        <p class="note note--3 reveal" style="--d:4"><b>Chậu cây</b>Góc xanh cho mắt nghỉ</p>
      </div>
      <p class="studio__foot"><span>Studio · {{ $me['city'] }}</span><span>{{ $me['status'] }}</span></p>
    </section>

    <section class="svc" id="services">
      <img class="svc__capsule" src="{{ asset('img/glow/glass-capsule.webp') }}" alt="" width="900" height="300" loading="lazy" aria-hidden="true">
      <div class="wrap">
        <p class="eyebrow reveal">[ 06 ] Chuyên môn — <b>Services</b></p>
        <h2 class="split" aria-label="What I do.">{!! $split('What I do.', 'chrome') !!}</h2>
        <ul class="svc__list">
          @foreach ($services as $service)
            <li class="reveal"><i>{{ $n($loop->iteration) }}</i><h3>{{ $service->title }}<small>{{ $service->tr('title') }}</small></h3><p>{{ $service->tr('description') }}</p><span>{{ $service->tags->first()?->name ?? 'Theo dự án' }}</span><a href="#contact" aria-label="Liên hệ về {{ $service->tr('title') }}"><svg><use href="#i-arrow"/></svg></a></li>
          @endforeach
        </ul>
        <ol class="steps">
          @foreach ([['Khám phá', 'Discover', 'Trao đổi về mục tiêu, người xem và những gì bạn đang có sẵn.'], ['Định hướng', 'Define', 'Thống nhất phong cách, phạm vi và thời gian trước khi bắt tay vào làm.'], ['Thiết kế', 'Design', 'Làm bản đầu, nhận góp ý và chỉnh cho tới khi khớp với mục tiêu.'], ['Bàn giao', 'Deliver', 'Gửi file hoàn chỉnh đúng định dạng bạn cần để in, đăng hoặc chạy.']] as [$vi, $en, $text])
            <li class="reveal" style="--d:{{ $loop->index }}"><i aria-hidden="true"></i><small>{{ $n($loop->iteration) }}</small><h4>{{ $vi }}</h4><em>{{ $en }}</em><p>{{ $text }}</p></li>
          @endforeach
        </ol>
      </div>
    </section>

    <section class="nums" aria-label="Con số và khách hàng">
      <dl class="wrap domes">
        @foreach ($achievements as $a)<div class="reveal" style="--d:{{ $loop->index }}"><dd data-count>{{ $a->number }}</dd><dt>{{ $a->tr('label') }}</dt></div>@endforeach
        <div class="reveal" style="--d:{{ $achievements->count() }}"><dd data-count>{{ $projects->count() }}</dd><dt>Dự án trong kho</dt></div>
      </dl>
      <p class="nums__cap">Đã đồng hành cùng</p>
      <div class="marquee"><div>
        @foreach ([0, 1] as $copy)<ul @if ($copy) aria-hidden="true" @endif>@foreach ($me['partners'] as $partner)<li>{{ $partner }}<svg aria-hidden="true"><use href="#i-spark"/></svg></li>@endforeach</ul>@endforeach
      </div></div>
    </section>

    <section class="contact" id="contact">
      <div class="wrap contact__grid">
        <div>
          <p class="eyebrow reveal">[ 08 ] Liên hệ — <b>Contact</b></p>
          <h2 class="split" aria-label="Let's build something luminous.">{!! $split("Let's build something") !!}<br>{!! $split('luminous.', 'is-pixel', 19) !!}</h2>
          <p class="lead reveal" style="--d:2">Bạn đang có một thương hiệu, sự kiện hay sản phẩm cần hình ảnh? Nhắn mình vài dòng về ý tưởng, mình sẽ trả lời sớm.</p>
          <button type="button" class="mail reveal" style="--d:3" data-copy="{{ $me['email'] }}"><span><small>Email · bấm để sao chép</small><b>{{ $me['email'] }}</b></span><i aria-live="polite">COPY</i></button>
          <div class="links reveal" style="--d:4">
            <a href="mailto:{{ $me['email'] }}"><svg><use href="#i-chat"/></svg><span>Nhận báo giá</span></a>
            <a href="{{ $me['zalo'] }}" target="_blank" rel="noopener"><svg><use href="#i-chat"/></svg><span>Nhắn Zalo</span></a>
            <a href="tel:{{ $me['phone_tel'] }}"><svg><use href="#i-phone"/></svg><span>Gọi điện · {{ $me['phone'] }}</span></a>
            @if ($me['behance'])<a href="{{ $me['behance'] }}" target="_blank" rel="noopener"><svg><use href="#i-be"/></svg><span>Behance</span></a>@endif
            @if ($isLink($instagram))<a href="{{ $instagram }}" target="_blank" rel="noopener"><svg><use href="#i-insta"/></svg><span>Instagram</span></a>@endif
            @if ($isLink($facebook))<a href="{{ $facebook }}" target="_blank" rel="noopener"><svg><use href="#i-fb"/></svg><span>Facebook</span></a>@endif
          </div>
          <dl class="facts reveal" style="--d:5"><div><dt>Điện thoại / Zalo</dt><dd>{{ $me['phone'] }}</dd></div><div><dt>Nơi làm việc</dt><dd>{{ $me['city'] }}</dd></div><div><dt>Nhận dự án</dt><dd>{{ $me['status'] }}</dd></div></dl>
        </div>
        <a class="touch reveal reveal--zoom" href="mailto:{{ $me['email'] }}" aria-label="Gửi email để bắt đầu dự án">
          <span class="touch__box"><img class="touch__hand" src="{{ asset('img/glow/hand-touch.webp') }}" alt="" width="898" height="1122" loading="lazy"><i class="pulse"></i><i class="pulse"></i><span>Touch to start<br>— Dự án tiếp theo của bạn</span></span>
          <img class="touch__star" src="{{ asset('img/glow/glass-star.webp') }}" alt="" width="400" height="400" loading="lazy" aria-hidden="true">
        </a>
      </div>
    </section>
  </main>

  <footer class="foot">
    <div class="wrap">
      <p class="foot__name" aria-hidden="true">{{ $me['name'] }}</p>
      <div><span>© {{ $year }} {{ $me['name'] }} · Design beyond the screen</span>
        <nav aria-label="Liên kết cuối trang">@foreach (array_slice($nav, 1) as $id => $label)<a href="#{{ $id }}">{{ $label }}</a>@endforeach<a href="#top">Lên đầu trang ↑</a></nav></div>
    </div>
  </footer>

  <div class="rail">
    @if ($me['behance'])<a href="{{ $me['behance'] }}" target="_blank" rel="noopener" aria-label="Behance"><svg><use href="#i-be"/></svg></a>@endif
    @if ($isLink($instagram))<a href="{{ $instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><svg><use href="#i-insta"/></svg></a>@endif
    @if ($isLink($facebook))<a href="{{ $facebook }}" target="_blank" rel="noopener" aria-label="Facebook"><svg><use href="#i-fb"/></svg></a>@endif
  </div>
  <script src="{{ asset('js/glow.js') }}?v={{ filemtime(public_path('js/glow.js')) }}" defer></script>
</body>
</html>
