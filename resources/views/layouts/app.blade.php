@php
    use App\Support\ToolPages;

    $locales = config('locales.supported');
    $cur = app()->getLocale();
    [$curName, $dir, $htmlLang] = $locales[$cur];
    $tools = trans('pages.nav');
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $dir }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title')</title>
<meta name="description" content="@yield('description')">
<link rel="canonical" href="@yield('canonical')">
@stack('head')
<link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body>
<header>
  <a class="logo" href="{{ route('home', $cur) }}">Snap<span>Insta</span>.fun</a>
  <nav aria-label="{{ trans('pages.tools_h') }}">
    @foreach (ToolPages::ids() as $tid)
      <a href="{{ ToolPages::url($tid, $cur) }}" @class(['active' => ($activeTool ?? null) === $tid])>{{ $tools[$tid] }}</a>
    @endforeach
  </nav>
  <select id="lang" aria-label="Language" onchange="location.href=this.value">
    @foreach ($locales as $slug => [$name])
      <option value="{{ isset($activeTool) ? ToolPages::url($activeTool, $slug) : route('home', $slug) }}" @selected($slug === $cur)>{{ $name }}</option>
    @endforeach
  </select>
</header>
<main>
  <section class="hero">
    <h1>@yield('h1')</h1>
    <p>@yield('sub')</p>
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
  @yield('content')
</main>
<footer>
  <nav>
    @foreach (ToolPages::ids() as $tid)
      <a href="{{ ToolPages::url($tid, $cur) }}">{{ trans('pages.tools_h') }} – {{ $tools[$tid] }}</a>
    @endforeach
  </nav>
  <p>{{ __('foot') }}</p>
</footer>
<script src="{{ asset('assets/app.js') }}"></script>
</body>
</html>
