@php
    use App\Support\ToolPages;
    use Illuminate\Support\Carbon;

    $locales = config('locales.supported');
    $cur = app()->getLocale();
    [$curName, $dir, $htmlLang] = $locales[$cur];
    $tools = trans('pages.nav');
    $isPlain = $plainPage ?? false;
    $showMeta = ! $isPlain && ToolPages::hasContent($cur);
@endphp
<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $dir }}">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title')</title>
<meta name="description" content="@yield('description')">
<link rel="canonical" href="@yield('canonical')">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
<meta name="theme-color" content="#21759b">
@stack('head')
<link rel="stylesheet" href="{{ asset('assets/bootstrap-3.4.1.min.css') }}">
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
<div class="site container">
  <header class="site-header">
    <p class="site-title"><a href="{{ route('home', $cur) }}" rel="home">SnapInsta.fun</a></p>
    <p class="site-description">{{ trans('pages.tools_h') }} — {{ $tools['video'] }}, {{ $tools['photo'] }}, {{ $tools['reels'] }}</p>
    <nav class="main-navigation" aria-label="{{ trans('pages.tools_h') }}">
      <ul class="nav nav-pills">
        <li @class(['active' => ! isset($activeTool) && request()->routeIs('home')])><a href="{{ route('home', $cur) }}">{{ trans('pages.home') }}</a></li>
        @foreach (ToolPages::ids() as $tid)
          <li @class(['active' => ($activeTool ?? null) === $tid])><a href="{{ ToolPages::url($tid, $cur) }}">{{ $tools[$tid] }}</a></li>
        @endforeach
      </ul>
    </nav>
  </header>

  <div class="row site-content">
    <main class="col-md-8 content-area" id="main">
      @hasSection('breadcrumb')
        <ol class="breadcrumb">
          <li><a href="{{ route('home', $cur) }}">{{ trans('pages.home') }}</a></li>
          <li class="active">@yield('breadcrumb')</li>
        </ol>
      @endif

      <article class="post">
        <header class="entry-header">
          <h1 class="entry-title">@yield('h1')</h1>
          @if ($showMeta)
            <p class="entry-meta">{{ __('byline') }} · {{ __('updated', ['date' => Carbon::parse(config('pages.content_updated'))->locale($cur)->isoFormat('LL')]) }}</p>
          @elseif ($isPlain && trim($__env->yieldContent('sub')) !== '')
            <p class="entry-meta">@yield('sub')</p>
          @endif
        </header>

        @unless ($isPlain)
          <div class="well downloader">
            <p class="downloader-lead">@yield('sub')</p>
            <form id="form" data-extract="{{ route('extract') }}" data-dl="{{ route('dl') }}" data-lang="{{ $cur }}"
                  data-video="{{ __('dl_video') }}" data-photo="{{ __('dl_photo') }}"
                  data-searching="{{ __('searching') }}" data-clip="{{ __('clip_err') }}">
              <div class="downloader-form">
                <input id="url" class="form-control input-lg" type="url" required dir="ltr" placeholder="{{ __('ph') }}" autocomplete="off" aria-label="{{ __('ph') }}">
                <button type="button" id="paste" class="btn btn-default btn-lg">{{ __('paste') }}</button>
                <button type="submit" id="go" class="btn btn-primary btn-lg">{{ __('btn') }}</button>
              </div>
            </form>
            <p id="msg" class="help-block" role="alert"></p>
            <div id="result" class="row"></div>
          </div>
        @endunless

        <div class="entry-content">
          @yield('content')
        </div>
      </article>
    </main>

    <aside class="col-md-4 widget-area" aria-label="Sidebar">
      <section class="widget">
        <h2 class="widget-title">{{ __('w_about') }}</h2>
        <p>{{ __('w_about_text') }}</p>
      </section>

      <section class="widget">
        <h2 class="widget-title">{{ trans('pages.tools_h') }}</h2>
        <ul>
          @foreach (ToolPages::ids() as $tid)
            <li><a href="{{ ToolPages::url($tid, $cur) }}">{{ trans('pages.'.$tid.'.h1') }}</a></li>
          @endforeach
        </ul>
      </section>

      <section class="widget">
        <h2 class="widget-title"><label for="lang">{{ __('w_lang') }}</label></h2>
        <select id="lang" class="form-control" onchange="location.href=this.value">
          @foreach ($locales as $slug => [$name])
            <option value="{{ isset($activeTool) ? ToolPages::url($activeTool, $slug) : route('home', $slug) }}" @selected($slug === $cur)>{{ $name }}</option>
          @endforeach
        </select>
      </section>

      <section class="widget">
        <h2 class="widget-title">{{ __('w_pages') }}</h2>
        <ul>
          @foreach (ToolPages::infoIds() as $infoId)
            <li><a href="{{ ToolPages::url($infoId, $cur) }}">{{ trans('info.nav.'.$infoId) }}</a></li>
          @endforeach
          <li><a href="{{ route('sitemap.page', $cur) }}">{{ trans('pages.sitemap') }}</a></li>
        </ul>
      </section>
    </aside>
  </div>

  <footer class="site-footer">
    <div class="row">
      <div class="col-sm-4">
        <h2 class="widget-title">{{ __('w_about') }}</h2>
        <p>{{ __('foot') }}</p>
      </div>
      <div class="col-sm-4">
        <h2 class="widget-title">{{ trans('pages.tools_h') }}</h2>
        <ul class="list-unstyled">
          @foreach (ToolPages::ids() as $tid)
            <li><a href="{{ ToolPages::url($tid, $cur) }}">{{ trans('pages.tools_h') }} – {{ $tools[$tid] }}</a></li>
          @endforeach
        </ul>
      </div>
      <div class="col-sm-4">
        <h2 class="widget-title">{{ __('w_pages') }}</h2>
        <ul class="list-unstyled">
          @foreach (ToolPages::infoIds() as $infoId)
            <li><a href="{{ ToolPages::url($infoId, $cur) }}">{{ trans('info.nav.'.$infoId) }}</a></li>
          @endforeach
          <li><a href="{{ route('sitemap.page', $cur) }}">{{ trans('pages.sitemap') }}</a></li>
        </ul>
      </div>
    </div>
    <p class="site-info">&copy; {{ date('Y') }} SnapInsta.fun</p>
  </footer>
</div>
@unless ($isPlain)
<script src="{{ asset('assets/app.js') }}"></script>
@endunless
</body>
</html>
