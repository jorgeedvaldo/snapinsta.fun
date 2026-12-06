@php
    $locales = config('locales.supported');
    $cur = app()->getLocale();
    [$curName, $dir, $htmlLang] = $locales[$cur];
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $dir }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ __('title') }}</title>
<meta name="description" content="{{ __('desc') }}">
<link rel="canonical" href="{{ route('home', $cur) }}">
@foreach ($locales as $slug => [$name, $d, $hl])
<link rel="alternate" hreflang="{{ $hl }}" href="{{ route('home', $slug) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ route('home', config('locales.default')) }}">
<link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body>
<header>
  <a class="logo" href="{{ route('home', $cur) }}">Snap<span>Insta</span>.fun</a>
  <select id="lang" aria-label="Language" onchange="location.href=this.value">
    @foreach ($locales as $slug => [$name])
      <option value="{{ route('home', $slug) }}" @selected($slug === $cur)>{{ $name }}</option>
    @endforeach
  </select>
</header>
<main>
  <section class="hero">
    <h1>{{ __('h1') }}</h1>
    <p>{{ __('sub') }}</p>
    <form id="form" data-extract="{{ route('extract') }}" data-dl="{{ route('dl') }}" data-lang="{{ $cur }}"
          data-video="{{ __('dl_video') }}" data-photo="{{ __('dl_photo') }}"
          data-searching="{{ __('searching') }}" data-clip="{{ __('clip_err') }}">
      <input id="url" type="url" required dir="ltr" placeholder="{{ __('ph') }}" autocomplete="off">
      <button type="button" id="paste">{{ __('paste') }}</button>
      <button type="submit" id="go">{{ __('btn') }}</button>
    </form>
    <p id="msg" role="alert"></p>
    <div id="result"></div>
  </section>
  <section class="how">
    <h2>{{ __('how') }}</h2>
    <ol><li>{{ __('s1') }}</li><li>{{ __('s2') }}</li><li>{{ __('s3') }}</li></ol>
    <h2>{{ __('faq') }}</h2>
    <details><summary>{{ __('q1') }}</summary><p>{{ __('a1') }}</p></details>
    <details><summary>{{ __('q2') }}</summary><p>{{ __('a2') }}</p></details>
    <details><summary>{{ __('q3') }}</summary><p>{{ __('a3') }}</p></details>
  </section>
</main>
<footer>{{ __('foot') }}</footer>
<script src="{{ asset('assets/app.js') }}"></script>
</body>
</html>
