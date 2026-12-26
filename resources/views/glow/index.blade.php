@php
  $s = fn (string $key, string $default = '') => $settings[$key] ?? $default;
  $avatar = $s('avatar_image', 'avatars/avatar.png');
  $avatarUrl = $avatar === 'avatars/avatar.png' ? asset('img/stage/avatar.webp') : asset('storage/'.$avatar);
  // Gắn phiên bản để đổi hình là trình duyệt tải lại.
  $art = fn (string $file) => asset('img/glow/'.$file).'?v='.filemtime(public_path('img/glow/'.$file));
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

  $nav = ['top' => __('Home'), 'about' => __('About'), 'archive' => 'Archive', 'work' => __('Projects'), 'studio' => 'Studio', 'pricing' => __('Pricing'), 'contact' => __('Contact')];
  $other = app()->getLocale() === 'vi' ? 'en' : 'vi';
  $icons = ['camera', 'pen', 'play', 'screen', 'spark'];
  $folderNames = ['design' => 'Design & Brand', 'photography' => 'Photography', 'video' => 'Video', 'web' => 'Web / UI', 'app' => 'App', 'uiux' => 'UI / UX'];
  $tints = ['#e7190f', '#f23852', '#e0530e', '#d8a012', '#f12b3f', '#e7190f'];
  $n = fn (int $i) => str_pad((string) $i, 2, '0', STR_PAD_LEFT);
  $total = $featured->count();
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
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
  <meta name="theme-color" content="#220609">
  @include('partials.favicon')
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600&family=Inter+Tight:wght@700;800;900&family=JetBrains+Mono:wght@500;600&family=VT323&display=swap">
  <link rel="stylesheet" href="{{ asset('css/glow.css') }}?v={{ filemtime(public_path('css/glow.css')) }}">
  <script>document.documentElement.classList.add('js')</script>
</head>
<body>
  @include('glow.defs')
  <a class="skip" href="#about">{{ __('Skip the intro') }}</a>
  <div class="progress" aria-hidden="true"></div>
  <div class="grain" aria-hidden="true"></div>
  <div class="cur off" aria-hidden="true"></div>
  <div class="ring off" aria-hidden="true"><span>{{ __('VIEW') }}</span></div>
  <div class="peek" aria-hidden="true">@foreach ($services as $service)@if ($shot = $featured->values()->get($loop->index % max(1, $total)))<img src="{{ $shot->image_url }}" alt="" loading="lazy">@endif @endforeach</div>

  <header class="nav">
    <a class="logo" href="#top" aria-label="{{ implode(' ', $me['mark']) }}, {{ __('back to top') }}"><svg><use href="#s-cat"/></svg><b>{{ $me['mark'][0] }} <em>{{ $me['mark'][1] }}</em></b></a>
    <nav id="menu" aria-label="{{ __('Main menu') }}">
      <ul>
        @foreach ($nav as $id => $label)
          <li><a href="#{{ $id }}"><small>{{ $n($loop->iteration) }}</small>{{ $label }}</a></li>
        @endforeach
      </ul>
    </nav>
    <div class="nav__status"><span>{{ $me['city'] }}</span><span class="live">{{ $me['status'] }}</span><a class="lang" href="{{ route('lang.switch', $other) }}" lang="{{ $other }}" hreflang="{{ $other }}" aria-label="{{ $other === 'en' ? 'Switch to English' : 'Chuyển sang tiếng Việt' }}">{{ Str::upper($other) }}</a></div>
    <button class="burger" type="button" aria-controls="menu" aria-expanded="false" aria-label="{{ __('Open menu') }}" data-open="{{ __('Open menu') }}" data-close="{{ __('Close menu') }}"><i></i><i></i><i></i></button>
  </header>

  <main>
    <section class="hero" id="top">
      <div class="hero__bg" aria-hidden="true"><i class="glow"></i><i class="wine"></i><i class="gold"></i><i class="beam"></i><i class="grid"></i><i class="square" data-depth style="--depth:49"></i><i class="letter" data-depth style="--depth:58">X</i></div>
      <p class="meta meta--l">[ 01 ] Portfolio <b>{{ $year }}</b><br>{{ $me['role'] }}</p>
      <p class="meta meta--r">{{ $me['coords'] }}<br>Ver. <b>Glow//{{ $year }}</b> — {{ $achievements->firstWhere('label', 'Years of experience')?->number ?? '' }} {{ __('years of experience') }}</p>
      <h1 aria-label="Design beyond the screen.">
        <span class="row row--1">{!! $split('Design', 'chrome') !!}</span>
        <span class="row row--2">
          <span class="who" aria-hidden="true"><svg><use href="#s-cat"/></svg><span>{{ $me['name'] }}<em>{{ $me['role'] }}</em></span></span>
          <span class="pill" aria-hidden="true">beyond</span>
        </span>
        <span class="row row--3"><img class="pixel" src="{{ $art('pixel-cursor.webp') }}" alt="" width="400" height="400" aria-hidden="true">{!! $split('The', 'chrome') !!} {!! $split('screen', 'chrome', 4) !!}<span class="dot" style="--i:10" aria-hidden="true">.</span></span>
      </h1>
      <div class="obj obj--star" data-depth style="--depth:16" aria-hidden="true"><img src="{{ $art('glass-star.webp') }}" alt="" width="400" height="400"></div>
      <div class="obj obj--cursor" data-depth style="--depth:22" aria-hidden="true"><img src="{{ $art('glass-cursor.webp') }}" alt="" width="460" height="460"></div>
      <div class="obj obj--ring" data-depth style="--depth:32" aria-hidden="true"><img src="{{ $art('chrome-liquid.webp') }}" alt="" width="640" height="640"></div>
      <div class="hero__cta">
        <p><b>{{ $me['name'] }}</b> — {{ $me['intro'] }}</p>
        <div><a class="btn btn--red" href="#work">{{ __('See projects') }} <svg><use href="#i-arrow"/></svg></a><a class="btn" href="#contact">{{ __('Contact') }}</a></div>
      </div>
      <div class="hero__foot">
        <ul>@foreach ($services as $service)<li>{{ $service->title }}</li>@endforeach</ul>
        <a href="#about">{{ __('Scroll down') }}</a>
      </div>
    </section>

    <section class="about" id="about">
      <div class="wrap about__grid">
        <div class="frame reveal reveal--left">
          <div class="portrait"><img src="{{ $avatarUrl }}" alt="{{ __('Portrait of') }} {{ $me['name'] }}" width="1000" height="1000" loading="lazy">
            <span class="tag tag--tl">{{ $me['name'] }}<b>● Rec</b></span><span class="tag tag--br">{{ $me['city'] }} — {{ $year }}</span></div>
          <img class="frame__star" src="{{ $art('glass-star.webp') }}" alt="" width="400" height="400" loading="lazy" data-speed="-.12" aria-hidden="true">
          <img class="frame__cursor" src="{{ $art('glass-cursor.webp') }}" alt="" width="460" height="460" loading="lazy" data-speed=".18" aria-hidden="true">
        </div>
        <div>
          <p class="eyebrow reveal">[ 02 ] {{ __('Introduction') }} — <b>About</b></p>
          <h2 class="split" aria-label="I design brands that glow — on every screen.">{!! $split('I design brands that') !!} {!! $split('glow', 'is-glow', 17) !!} {!! $split('— on every screen.', '', 21) !!}</h2>
          <p class="lead reveal" style="--d:2">{{ $s('about_text') }}</p>
          <div class="tabs reveal" style="--d:3" role="tablist" aria-label="{{ __('Expertise') }}">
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
        <p class="path reveal" style="--d:2">C:/{{ Str::upper($me['mark'][0]) }}/ARCHIVE · <b>{{ __(':count folders', ['count' => $folders->count()]) }}</b> · {{ __(':count projects', ['count' => $folders->flatten()->count()]) }} · {{ __('click a folder to open it') }}</p>
        <div class="folders" role="tablist" aria-label="{{ __('Project folders') }}">
          @foreach ($folders as $type => $items)
            <button type="button" class="folder reveal" style="--d:{{ $loop->index }}" role="tab" id="folder-{{ $type }}" aria-controls="files-{{ $type }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? 0 : -1 }}">
              <img class="folder__back" src="{{ $art('folder-back.webp') }}" alt="" width="800" height="667" loading="lazy" aria-hidden="true">
              <span class="folder__cards" aria-hidden="true">
                <span class="card card--id"><small>Designer</small><b>{{ $me['name'] }}</b><small>Folder</small><b>{{ $folderNames[$type] ?? $type }}</b></span>
                {{-- Ảnh bìa thư mục ưu tiên dự án tiêu biểu --}}
                @php($covers = $featured->where('type', $type)->concat($items)->unique('id')->values())
                @foreach ([$covers->get(1) ?? $covers->first(), $covers->first()] as $p)<img class="card" src="{{ $p->image_url }}" alt="" loading="lazy">@endforeach
              </span>
              <img class="folder__front" src="{{ $art('folder-front.webp') }}" alt="" width="800" height="667" loading="lazy" aria-hidden="true">
              <span class="folder__label"><i>{{ $n($loop->iteration) }}</i><span><b>{{ $folderNames[$type] ?? $type }}</b><small>{{ trans_choice(':count project|:count projects', $items->count()) }}</small></span></span>
            </button>
          @endforeach
        </div>
        @foreach ($folders as $type => $items)
          <div class="files reveal" id="files-{{ $type }}" role="tabpanel" aria-labelledby="folder-{{ $type }}" @if (! $loop->first) hidden @endif>
            <p class="files__bar"><i></i><i></i><i></i><span>C:/ARCHIVE/<b>{{ $n($loop->iteration) }}_{{ Str::upper(Str::slug($folderNames[$type] ?? $type)) }}</b></span></p>
            <ul>
              @foreach ($items as $p)
                <li style="--i:{{ min($loop->index, 12) }}" data-thumb="{{ $p->image_url }}"><a @if ($isLink($p->link)) href="{{ $p->link }}" target="_blank" rel="noopener" @endif><i></i><b>{{ $p->tr('title') }}</b><span>{{ $p->tags->pluck('name')->join(' · ') }}</span><span>{{ __($p->type_label) }}</span><em aria-hidden="true">{{ $isLink($p->link) ? '↗' : '' }}</em></a></li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </div>
    </section>

    <section class="work" id="work">
      <div class="wrap">
        <p class="eyebrow reveal">[ 04 ] {{ __('Featured projects') }} — <b>{{ $n($total) }}</b></p>
        <h2 class="split" aria-label="Selected works.">{!! $split('Selected works.', 'chrome') !!}</h2>
        <p class="work__intro reveal" style="--d:2">{{ __(':total projects picked from a library of :count, across design, photography, video and web.', ['total' => $total, 'count' => $projects->count()]) }}</p>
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
                  <div><dt>{{ __('Field') }}</dt><dd>{{ __($p->type_label) }}</dd></div>
                  <div><dt>{{ __('Format') }}</dt><dd>{{ $p->tags->first()?->name ?? '—' }}</dd></div>
                  <div><dt>{{ __('Hosted on') }}</dt><dd>{{ match (true) { ! $isLink($p->link) => 'Portfolio', str_contains($p->link, 'github.com') => 'GitHub', str_contains($p->link, 'drive.google.com') => 'Google Drive', default => 'Website' } }}</dd></div>
                </dl>
                <ul class="chips">@foreach ($p->tags as $tag)<li>{{ $tag->name }}</li>@endforeach</ul>
                @if ($isLink($p->link))<a class="btn btn--pill" href="{{ $p->link }}" target="_blank" rel="noopener">{{ __('View project details') }} <i aria-hidden="true">↗</i></a>@endif
              </li>
            @endforeach
          </ol>
        </div>
      </div>
    </section>

    <section class="studio" id="studio">
      <div class="studio__box">
        <img class="studio__scene" src="{{ $art('studio-workspace.webp') }}" alt="" width="1536" height="1024" loading="lazy" aria-hidden="true">
        <div class="studio__title">
          <p>[ 05 ] {{ __('Inside the studio') }}</p>
          <h2>Next<br>Project.</h2>
          <ul>@foreach ($services as $service)<li><svg aria-hidden="true"><use href="#i-check"/></svg>{{ $service->tr('title') }}</li>@endforeach</ul>
        </div>
        <p class="note note--1 reveal" style="--d:2"><b>{{ __('Desk lamp') }}</b>{{ __('If it is on, I am working') }}</p>
        <p class="note note--2 reveal" style="--d:3"><b>Laptop</b>{{ $tools->take(4)->pluck('name')->join(' · ') }}</p>
        <p class="note note--3 reveal" style="--d:4"><b>{{ __('Plant') }}</b>{{ __('A green spot to rest the eyes') }}</p>
      </div>
      <p class="studio__foot"><span>Studio · {{ $me['city'] }}</span><span>{{ $me['status'] }}</span></p>
    </section>

    <section class="svc" id="services">
      <img class="svc__capsule" src="{{ $art('glass-capsule.webp') }}" alt="" width="900" height="300" loading="lazy" aria-hidden="true">
      <div class="wrap">
        <p class="eyebrow reveal">[ 06 ] {{ __('Expertise') }} — <b>Services</b></p>
        <h2 class="split" aria-label="What I do.">{!! $split('What I do.', 'chrome') !!}</h2>
        <ul class="svc__list">
          @foreach ($services as $service)
            <li class="reveal"><i>{{ $n($loop->iteration) }}</i><h3>{{ $service->title }}@if ($service->tr('title') !== $service->title)<small>{{ $service->tr('title') }}</small>@endif</h3><p>{{ $service->tr('description') }}</p><span>{{ $service->tags->first()?->name ?? __('Per project') }}</span><a href="#contact" aria-label="{{ __('Get in touch about') }} {{ $service->tr('title') }}"><svg><use href="#i-arrow"/></svg></a></li>
          @endforeach
        </ul>
        <ol class="steps">
          @foreach (['Discover' => 'We talk through your goals, your audience and what you already have.', 'Define' => 'We agree on style, scope and timing before any work starts.', 'Design' => 'I make a first version, take your feedback and refine it until it meets the goal.', 'Deliver' => 'You get finished files in the formats you need to print, post or run.'] as $step => $text)
            <li class="reveal" style="--d:{{ $loop->index }}"><i aria-hidden="true"></i><small>{{ $n($loop->iteration) }}</small><h4>{{ __($step) }}</h4>@if (__($step) !== $step)<em>{{ $step }}</em>@endif<p>{{ __($text) }}</p></li>
          @endforeach
        </ol>
      </div>
    </section>

    <section class="price" id="pricing">
      <div class="wrap">
        <p class="eyebrow reveal">[ 07 ] {{ __('Photo and video packages') }} — <b>Pricing</b></p>
        <h2 class="split" aria-label="Photo &amp; video.">{!! $split('Photo & video.', 'chrome') !!}</h2>
        <div class="price__grid">
          @foreach ($me['pricing']['packages'] as $pack)
            <article class="pack reveal" style="--d:{{ $loop->index }}">
              <h3>{{ $pack['name'] }}</h3>
              <p class="pack__price">{{ $pack['price'] }} <small>{{ app()->getLocale() === 'vi' ? 'VNĐ' : 'VND' }}</small></p>
              <ul>@foreach ($pack['items'] as $item)<li><svg aria-hidden="true"><use href="#i-check"/></svg>{{ $item }}</li>@endforeach</ul>
              <a class="btn" href="#write" data-pack="{{ __('I would like to book the photo and video :name (:price VND).', ['name' => Str::lower($pack['name']), 'price' => $pack['price']]) }}">{{ __('Book :name', ['name' => Str::lower($pack['name'])]) }} <svg aria-hidden="true"><use href="#i-arrow"/></svg></a>
            </article>
          @endforeach
        </div>
        <h3 class="price__sub reveal">{{ __('Photo only or video only') }}</h3>
        <div class="price__grid price__grid--two">
          @foreach ($me['pricing']['singles'] as $single)
            <article class="pack reveal" style="--d:{{ $loop->index }}">
              <h3>{{ $single['name'] }}</h3>
              <p class="pack__text">{{ $single['text'] }}</p>
              <dl>@foreach ($single['rates'] as $time => $price)<div><dt>{{ $time }}</dt><dd>{{ $price }} <small>{{ app()->getLocale() === 'vi' ? 'VNĐ' : 'VND' }}</small></dd></div>@endforeach</dl>
              <a class="btn" href="#write" data-pack="{{ __('I would like to book: :name.', ['name' => Str::lower($single['name'])]) }}">{{ __('Book :name', ['name' => Str::lower($single['name'])]) }} <svg aria-hidden="true"><use href="#i-arrow"/></svg></a>
            </article>
          @endforeach
        </div>
        <div class="price__time reveal">
          <h3>{{ __('Estimated delivery') }}</h3>
          <dl>@foreach ($me['pricing']['delivery'] as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach</dl>
        </div>
        <p class="price__note reveal">{{ $me['pricing']['note'] }}</p>
      </div>
    </section>

    <section class="nums" aria-label="{{ __('Numbers and clients') }}">
      <dl class="wrap domes">
        @foreach ($achievements as $a)<div class="reveal" style="--d:{{ $loop->index }}"><dd data-count>{{ $a->number }}</dd><dt>{{ $a->tr('label') }}</dt></div>@endforeach
        <div class="reveal" style="--d:{{ $achievements->count() }}"><dd data-count>{{ $projects->count() }}</dd><dt>{{ __('Projects in the library') }}</dt></div>
      </dl>
      <p class="nums__cap">{{ __('I have worked with') }}</p>
      <div class="marquee"><div>
        @foreach ([0, 1] as $copy)<ul @if ($copy) aria-hidden="true" @endif>@foreach ($me['partners'] as $partner)<li>{{ $partner }}<svg aria-hidden="true"><use href="#i-spark"/></svg></li>@endforeach</ul>@endforeach
      </div></div>
    </section>

    <section class="contact" id="contact">
      <div class="wrap contact__grid">
        <div>
          <p class="eyebrow reveal">[ 08 ] {{ __('Get in touch') }} — <b>Contact</b></p>
          <h2 class="split" aria-label="Let's build something luminous.">{!! $split("Let's build something") !!}<br>{!! $split('luminous.', 'is-pixel', 19) !!}</h2>
          <p class="lead reveal" style="--d:2">{{ __('Have a brand, an event or a product that needs visuals? Send me a few lines about your idea and I will reply soon.') }}</p>
          <button type="button" class="mail reveal" style="--d:3" data-copy="{{ $me['email'] }}" data-done="{{ __('COPIED') }}"><span><small>{{ __('Email · click to copy') }}</small><b>{{ $me['email'] }}</b></span><i aria-live="polite">COPY</i></button>
          <div class="links reveal" style="--d:4">
            <a href="#write"><svg><use href="#i-chat"/></svg><span>{{ __('Get a quote') }}</span></a>
            <a href="{{ $me['zalo'] }}" target="_blank" rel="noopener"><svg><use href="#i-chat"/></svg><span>{{ __('Message on Zalo') }}</span></a>
            <a href="tel:{{ $me['phone_tel'] }}"><svg><use href="#i-phone"/></svg><span>{{ __('Call') }} · {{ $me['phone'] }}</span></a>
            @if ($me['behance'])<a href="{{ $me['behance'] }}" target="_blank" rel="noopener"><svg><use href="#i-be"/></svg><span>Behance</span></a>@endif
            @if ($isLink($instagram))<a href="{{ $instagram }}" target="_blank" rel="noopener"><svg><use href="#i-insta"/></svg><span>Instagram</span></a>@endif
            @if ($isLink($facebook))<a href="{{ $facebook }}" target="_blank" rel="noopener"><svg><use href="#i-fb"/></svg><span>Facebook</span></a>@endif
          </div>
          <dl class="facts reveal" style="--d:5"><div><dt>{{ __('Phone / Zalo') }}</dt><dd>{{ $me['phone'] }}</dd></div><div><dt>{{ __('Based in') }}</dt><dd>{{ $me['city'] }}</dd></div><div><dt>{{ __('Availability') }}</dt><dd>{{ $me['status'] }}</dd></div></dl>
        </div>
        <a class="touch reveal reveal--zoom" href="mailto:{{ $me['email'] }}" aria-label="{{ __('Send an email to start a project') }}">
          <span class="touch__box"><img class="touch__hand" src="{{ $art('hand-touch.webp') }}" alt="" width="898" height="1122" loading="lazy"><i class="pulse"></i><i class="pulse"></i><span>Touch to start<br>— {{ __('Your next project') }}</span></span>
          <img class="touch__star" src="{{ $art('glass-star.webp') }}" alt="" width="400" height="400" loading="lazy" aria-hidden="true">
        </a>
      </div>
      <form class="wrap write reveal" id="write" action="{{ route('contact.send') }}" method="POST"
        data-sending="{{ __('Sending…') }}"
        data-ok="{{ __("Thanks for your message. I'll get back as soon as possible.") }}"
        data-invalid="{{ __('Please check the highlighted fields.') }}"
        data-error="{{ __('Message not sent yet.') }}"
        data-mail="{{ __('Send it by email instead') }}" data-to="{{ $me['email'] }}">
        @csrf
        <h3>{{ __('Tell me about your project') }}</h3>
        <label>{{ __('Your Name*') }}<input name="name" autocomplete="name" maxlength="255" required></label>
        <label>{{ __('Company Name') }}<input name="company" autocomplete="organization" maxlength="255"></label>
        <label>{{ __('Email address*') }}<input type="email" name="email" autocomplete="email" maxlength="255" required></label>
        <label>{{ __('Phone Number*') }}<input type="tel" name="phone" autocomplete="tel" maxlength="50" required></label>
        <label class="wide">{{ __('A Few Words*') }}<textarea name="message" rows="5" maxlength="5000" required></textarea></label>
        <div class="wide write__end"><button class="btn btn--red" type="submit">{{ __('Send Message') }} <svg aria-hidden="true"><use href="#i-arrow"/></svg></button><p class="write__status" role="status"></p></div>
      </form>
    </section>
  </main>

  <footer class="foot">
    <div class="wrap">
      <p class="foot__name" aria-hidden="true">{{ $me['name'] }}</p>
      <div><span>© {{ $year }} {{ $me['name'] }} · Design beyond the screen</span>
        <nav aria-label="{{ __('Footer links') }}">@foreach (array_slice($nav, 1) as $id => $label)<a href="#{{ $id }}">{{ $label }}</a>@endforeach<a href="#top">{{ __('Back to top ↑') }}</a></nav></div>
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
