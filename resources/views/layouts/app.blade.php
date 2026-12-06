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
@if ($gtmId = config('services.google.tag_manager_id'))
<script async src="https://www.googletagmanager.com/gtm.js?id={{ $gtmId }}"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  dataLayer.push({'gtm.start': new Date().getTime(), event: 'gtm.js'});
</script>
@endif
@if ($adsenseClient = config('services.google.adsense_client'))
<meta name="google-adsense-account" content="{{ $adsenseClient }}">
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ $adsenseClient }}" crossorigin="anonymous"></script>
@endif
</head>
<body>
@if ($gtmId)
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endif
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
    @unless ($plainPage ?? false)
    <form id="form" data-extract="{{ route('extract') }}" data-dl="{{ route('dl') }}" data-lang="{{ $cur }}"
          data-video="{{ __('dl_video') }}" data-photo="{{ __('dl_photo') }}"
          data-searching="{{ __('searching') }}" data-clip="{{ __('clip_err') }}">
      <input id="url" type="url" required dir="ltr" placeholder="{{ __('ph') }}" autocomplete="off">
      <button type="button" id="paste">{{ __('paste') }}</button>
      <button type="submit" id="go">{{ __('btn') }}</button>
    </form>
    <p id="msg" role="alert"></p>
    <div id="result"></div>
    @endunless
  </section>
  @yield('content')
</main>
<footer>
  <nav>
    @foreach (ToolPages::ids() as $tid)
      <a href="{{ ToolPages::url($tid, $cur) }}">{{ trans('pages.tools_h') }} – {{ $tools[$tid] }}</a>
    @endforeach
    <a href="{{ route('sitemap.page', $cur) }}">{{ trans('pages.sitemap') }}</a>
  </nav>
  <nav>
    @foreach (ToolPages::infoIds() as $infoId)
      <a href="{{ ToolPages::url($infoId, $cur) }}">{{ trans('info.nav.'.$infoId) }}</a>
    @endforeach
  </nav>
  <p>{{ __('foot') }}</p>
</footer>
@unless ($plainPage ?? false)
<script src="{{ asset('assets/app.js') }}"></script>
@endunless
</body>
</html>
