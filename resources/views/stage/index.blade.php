@php
  $s = fn (string $key, string $default = '') => $settings[$key] ?? $default;
  $avatar = $s('avatar_image', 'avatars/avatar.png');
  // Ảnh gốc nặng ~13MB nên dùng bản nén; đổi avatar trong admin thì lấy đúng ảnh mới.
  $avatarUrl = $avatar === 'avatars/avatar.png' ? asset('img/stage/avatar.webp') : asset('storage/'.$avatar);
  $types = collect(\App\Models\Project::TYPE_LABELS)->only($projects->pluck('type')->unique()->all());
  $nav = ['work' => 'Portfolio', 'about' => 'About Me', 'resume' => 'Resume', 'contact' => 'Contact'];
  $other = app()->getLocale() === 'vi' ? 'en' : 'vi';
  $visible = 10;
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $s('name') }} — {{ __('Portfolio') }}</title>
  <meta name="description" content="{{ \Illuminate\Support\Str::limit($s('about_text'), 155) }}">
  <meta name="robots" content="noindex">
  <meta name="theme-color" content="#1a0f1c">
  <link rel="icon" href="{{ asset('img/favicon/favicon.ico') }}" sizes="any">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600&family=Bricolage+Grotesque:opsz,wght@12..96,500..800&display=swap">
  <link rel="stylesheet" href="{{ asset('css/stage.css') }}?v={{ filemtime(public_path('css/stage.css')) }}">
  <script>document.documentElement.classList.add('js')</script>
</head>
<body>
  <a class="skip" href="#main">{{ __('Skip to content') }}</a>

  <header class="top">
    <a class="top__name" href="#home">{{ $s('name') }}</a>
    <nav class="top__nav" aria-label="{{ __('Main menu') }}">
      @foreach ($nav as $id => $label)
        <a href="#{{ $id }}">{{ __($label) }}</a>
      @endforeach
    </nav>
    <a class="top__lang" href="{{ route('lang.switch', $other) }}" hreflang="{{ $other }}">{{ $other === 'vi' ? 'Tiếng Việt' : 'English' }}</a>
  </header>

  <main id="main">
    <section class="hero" id="home">
      <div class="beams" aria-hidden="true"><i></i><i></i><i></i></div>
      <div class="hero__text">
        <p class="hero__hello">{{ $s('headline_subtitle') }}</p>
        <h1>{!! $s('headline_title') !!}</h1>
        <div class="actions">
          <a class="btn btn--main" href="#work">{{ __('See the rundown') }}</a>
          <a class="btn" href="{{ $s('cv_url', '#') }}" target="_blank" rel="noopener">{{ __('Download CV') }}</a>
        </div>
      </div>
      <div class="hero__photo">
        <img src="{{ $avatarUrl }}" width="1000" height="1000" alt="{{ $s('name') }}" fetchpriority="high">
      </div>
    </section>

    <section class="work" id="work">
      <div class="head">
        <h2>{{ __('The rundown') }}</h2>
        <div class="filters" role="group" aria-label="{{ __('Project type') }}">
          <button type="button" data-type="all" aria-pressed="true">{{ __('All') }} <span>{{ $projects->count() }}</span></button>
          @foreach ($types as $key => $label)
            <button type="button" data-type="{{ $key }}" aria-pressed="false">{{ __($label) }} <span>{{ $projects->where('type', $key)->count() }}</span></button>
          @endforeach
        </div>
      </div>

      <div class="work__body">
        <ol class="cues" data-visible="{{ $visible }}">
          @foreach ($projects as $project)
            <li class="cue" data-type="{{ $project->type }}">
              <button type="button" class="cue__btn"
                data-album="{{ json_encode(array_column($project->album_items, 'src')) }}"
                data-title="{{ $project->tr('title') }}"
                data-text="{{ $project->tr('description') }}"
                data-link="{{ $project->link }}">
                <img src="{{ $project->image_url }}" alt="" loading="lazy" width="120" height="120">
                <span class="cue__title">{{ $project->tr('title') }}</span>
                <span class="cue__tags">{{ $project->tags->pluck('name')->join(', ') }}</span>
                <span class="cue__type">{{ __($project->type_label) }}</span>
              </button>
            </li>
          @endforeach
        </ol>
        <div class="monitor" aria-hidden="true"><img src="{{ $projects->first()?->image_url }}" alt=""></div>
      </div>
      <button type="button" class="btn more" hidden>{{ __('Show all :count projects', ['count' => $projects->count()]) }}</button>
    </section>

    <section class="about" id="about">
      <div class="about__intro reveal">
        <h2>{{ __('Behind the scenes') }}</h2>
        <p class="about__text">{{ $s('about_text') }}</p>
        <a class="btn" href="{{ $s('about_cv_url', '#') }}" target="_blank" rel="noopener">{{ __('Download CV') }}</a>
      </div>
      <dl class="stats reveal">
        @foreach ($achievements as $achievement)
          <div><dt>{{ $achievement->tr('label') }}</dt><dd>{{ $achievement->number }}</dd></div>
        @endforeach
      </dl>

      <h3>{{ __('What I do') }}</h3>
      <div class="services">
        @foreach ($services as $service)
          <article class="service reveal">
            <img src="{{ $service->image_url }}" alt="" loading="lazy">
            <h4>{{ $service->tr('title') }}</h4>
            <p>{{ $service->tr('description') }}</p>
          </article>
        @endforeach
      </div>
    </section>

    <section class="resume" id="resume">
      <h2>{{ __('Backstory') }}</h2>
      <div class="resume__cols">
        @foreach (['Work experience' => $experience, 'My education' => $education] as $heading => $entries)
          <div>
            <h3>{{ __($heading) }}</h3>
            <ol class="line">
              @foreach ($entries as $entry)
                <li class="reveal">
                  <p class="line__period">{{ $entry->tr('period') }}</p>
                  <h4>{{ $entry->tr('title') }}</h4>
                  @if ($entry->source_name)
                    <p class="line__source">
                      @if ($entry->source_url && ! str_starts_with($entry->source_url, '#'))
                        <a href="{{ $entry->source_url }}" target="_blank" rel="noopener">{{ $entry->source_name }}</a>
                      @else
                        {{ $entry->source_name }}
                      @endif
                    </p>
                  @endif
                  <p>{{ $entry->tr('description') }}</p>
                </li>
              @endforeach
            </ol>
          </div>
        @endforeach
      </div>
      <h3>{{ __('My favourite tools') }}</h3>
      <ul class="tools">
        @foreach ($tools as $tool)
          <li><img src="{{ $tool->icon_url }}" alt="" width="28" height="28" loading="lazy">{{ $tool->name }}</li>
        @endforeach
      </ul>
    </section>

    <section class="contact" id="contact">
      <div>
        <h2>{{ __('Your turn on stage') }}</h2>
        <ul class="contact__list">
          <li><a href="mailto:{{ $s('email') }}">{{ $s('email') }}</a></li>
          <li><a href="tel:{{ $s('phone_tel') }}">{{ $s('phone') }}</a></li>
          <li><a href="{{ $s('location_map_url', '#') }}" target="_blank" rel="noopener">{{ $s('location_text') }}</a></li>
          <li><a href="{{ $s('facebook_url', '#') }}" target="_blank" rel="noopener">Facebook</a></li>
          <li><a href="{{ $s('instagram_url', '#') }}" target="_blank" rel="noopener">Instagram</a></li>
        </ul>
      </div>
      <form class="form" action="{{ route('contact.send') }}" method="POST"
        data-sending="{{ __('Sending…') }}"
        data-ok="{{ __("Thanks for your message. I'll get back as soon as possible.") }}"
        data-error="{{ __('Message not sent. Please check the form or email me directly.') }}">
        @csrf
        <label>{{ __('Your Name*') }}<input name="name" autocomplete="name" maxlength="255" required></label>
        <label>{{ __('Company Name') }}<input name="company" autocomplete="organization" maxlength="255"></label>
        <label>{{ __('Email Adress*') }}<input type="email" name="email" autocomplete="email" maxlength="255" required></label>
        <label>{{ __('Phone Number*') }}<input type="tel" name="phone" autocomplete="tel" maxlength="50" required></label>
        <label class="wide">{{ __('A Few Words*') }}<textarea name="message" rows="5" maxlength="5000" required></textarea></label>
        <button class="btn btn--main" type="submit">{{ __('Send Message') }}</button>
        <p class="form__status" role="status"></p>
      </form>
    </section>
  </main>

  <footer class="foot">© {{ date('Y') }} {{ $s('name') }}</footer>

  <dialog class="viewer" aria-labelledby="viewer-title">
    <img class="viewer__img" src="data:," alt="">
    <div class="viewer__info">
      <h3 id="viewer-title"></h3>
      <p class="viewer__text"></p>
      <div class="actions">
        <a class="btn btn--main viewer__link" target="_blank" rel="noopener">{{ __('View project') }}</a>
        <button type="button" class="btn viewer__prev">{{ __('Previous') }}</button>
        <button type="button" class="btn viewer__next">{{ __('Next') }}</button>
        <button type="button" class="btn viewer__close">{{ __('Close') }}</button>
      </div>
    </div>
  </dialog>

  <script src="{{ asset('js/stage.js') }}?v={{ filemtime(public_path('js/stage.js')) }}" defer></script>
</body>
</html>
