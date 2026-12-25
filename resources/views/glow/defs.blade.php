@php
  // Vẽ hình pixel từ lưới ký tự: mỗi ký tự khác dấu chấm là một ô vuông.
  $pixels = function (array $rows, array $colors, float $dx = 0, float $dy = 0, float $size = 1.02) {
      $out = '';
      foreach ($rows as $y => $row) {
          foreach (str_split($row) as $x => $c) {
              if (isset($colors[$c])) {
                  $out .= '<rect x="'.($x + $dx).'" y="'.($y + $dy).'" width="'.$size.'" height="'.$size.'" fill="'.$colors[$c].'"/>';
              }
          }
      }
      return $out;
  };
  $arrow = ['w..........', 'ww.........', 'www........', 'wwww.......', 'wwwww......', 'wwwwww.....', 'wwwwwww....', 'wwwwwwww...', 'wwwwwwwww..', 'wwwwwwwwww.', 'wwwwww.....', 'www.www....', 'ww..www....', 'w....www...', '.....www...'];
@endphp
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <defs>

    <linearGradient id="g-cat" gradientUnits="userSpaceOnUse" x1="10" y1="75" x2="75" y2="10"><stop offset="0" stop-color="#f13b2b"/><stop offset="1" stop-color="#f9d895"/></linearGradient>
    <symbol id="s-cat" viewBox="0 0 85 85"><g fill="url(#g-cat)">@include('partials.cat-path')</g></symbol>

    @foreach ([
      'camera' => '<path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>',
      'pen' => '<circle cx="12" cy="12" r="8"/><path d="M12 4v16M4 12h16"/>',
      'play' => '<circle cx="12" cy="12" r="8.5"/><path d="M10 8.5v7l5.5-3.5z"/>',
      'screen' => '<rect x="3" y="5" width="18" height="12" rx="1.5"/><path d="M8.5 20.5h7M12 17v3.5"/>',
      'spark' => '<path d="M12 3c1 5.5 3.500 8 9 9-5.500 1-8 3.500-9 9-1-5.500-3.500-8-9-9 5.500-1 8-3.500 9-9z"/>',
      'chat' => '<path d="M4 5h16v11h-9l-4 3.500V16H4z"/>',
      'phone' => '<path d="M6.500 4l3 4.500-2 2c1 2.500 3.500 5 6 6l2-2 4.500 3c0 2-1.500 3-3 3C10.500 20.500 3.500 13.500 3.500 7c0-1.500 1-3 3-3z"/>',
      'insta' => '<rect x="4" y="4" width="16" height="16" rx="4.500"/><circle cx="12" cy="12" r="3.700"/><path d="M16.700 7.300h.01"/>',
      'fb' => '<path d="M14 21v-8h3l.5-3.500H14V7.500c0-1.200.6-2 2-2h1.500V2.600C16 2.400 10.500 1.800 10.500 7v2.500H7.500V13h3v8"/>',
      'be' => '<path d="M3 6.500h4.500a2.600 2.600 0 010 5.300H3zM3 11.800h5a2.900 2.900 0 010 5.800H3zM14 14h7c0-6-7-6-7 0 0 4.500 5.500 4.700 6.600 1.800M15 7.500h5"/>',
      'arrow' => '<path d="M4 12h15M13 6l6 6-6 6"/>',
      'check' => '<path d="M6 12.500l4 4 8-9"/>',
    ] as $id => $d)
      <symbol id="i-{{ $id }}" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="1.500" stroke-linecap="round" stroke-linejoin="round">{!! $d !!}</g></symbol>
    @endforeach
  </defs>
</svg>
