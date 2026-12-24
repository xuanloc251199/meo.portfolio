<!-- Avatar Side Block Start -->
<div id="avatar" class="avatar">
  <div class="avatar__container d-flex flex-column justify-content-lg-between">
    <!-- image and logo -->
    <div class="avatar__block">
      <div class="avatar__logo d-flex align-items-center">
        <div class="logo__image">
          <!-- Your Logo Here!!! -->
          <!--<img src="img/logo.svg" alt="Braxton - Personal Portfolio & Resume HTML Template Logo">-->
          <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
            width="85px" height="85px" viewBox="0 0 85 85"
            style="enable-background:new 0 0 85 85;" xml:space="preserve" class="gradient-fill">
            <style type="text/css">
              .gradient-fill {
                fill: url(#gradientFill);
              }
            </style>
            <g>
              <linearGradient id="gradientFill" gradientUnits="userSpaceOnUse" x1="9.9604" y1="75.0338" x2="75.0387" y2="9.9555">
                <stop  offset="0" style="stop-color:var(--accent)"/>
                <stop  offset="1" style="stop-color:var(--secondary)"/>
              </linearGradient>
              @include('partials.cat-path')
            </g>
          </svg>
        </div>
        <div class="logo__caption">
          <p>{!! $settings['logo_caption'] ?? '' !!}</p>
        </div>
      </div>
      <div class="avatar__image">
        <img src="{{ str_starts_with($settings['avatar_image'] ?? 'img/avatars/avatar.png', 'img/') ? asset($settings['avatar_image'] ?? 'img/avatars/avatar.png') : asset('storage/'.$settings['avatar_image']) }}" alt="{{ $settings['name'] ?? '' }}">
      </div>
    </div>
    <!-- data caption #1 -->
    <div class="avatar__block">
      <h6>
        <small class="top">{{ __('Specialization:') }}</small>
        {!! $settings['specialization'] ?? '' !!}
      </h6>
    </div>
    <!-- data caption #2 -->
    <div class="avatar__block">
      <h6>
        <small class="top">{{ __('Based in:') }}</small>
        {!! $settings['based_in'] ?? '' !!}
      </h6>
    </div>
    <!-- socials and CTA button -->
    <div class="avatar__block">
      <div class="avatar__socials">
        <ul class="socials-square d-flex justify-content-evenly">
          <li class="socials-square__item">
            <a class="socials-square__link btn" href="{{ $settings['facebook_url'] ?? '#' }}" target="_blank"><i class="ph-bold ph-facebook-logo"></i></a>
          </li>
          <li class="socials-square__item">
            <a class="socials-square__link btn" href="{{ $settings['instagram_url'] ?? '#' }}" target="_blank"><i class="ph-bold ph-instagram-logo"></i></a>
          </li>
        </ul>
      </div>
      <div class="avatar__btnholder">
        <a class="btn btn-default btn-fullwidth btn-hover btn-hover-accent" href="#contact" target="_blank">
          <span class="btn-caption">{{ __("Let's Work Together!") }}</span>
        </a>
      </div>
    </div>
  </div>
</div>
<!-- Avatar Side Block End -->
