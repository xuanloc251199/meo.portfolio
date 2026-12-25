{{-- Gắn phiên bản để đổi icon là trình duyệt tải lại. --}}
@php($icon = fn (string $file) => asset('img/favicon/'.$file).'?v='.filemtime(public_path('img/favicon/'.$file)))
<link rel="icon" href="{{ $icon('favicon.ico') }}" sizes="32x32">
<link rel="apple-touch-icon" href="{{ $icon('apple-touch-icon.png') }}">
<link rel="manifest" href="{{ $icon('manifest.webmanifest') }}">
