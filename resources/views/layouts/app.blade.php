@php
    use App\Support\Guides;
    use App\Support\ToolPages;
    use Illuminate\Support\Carbon;

    $locales = config('locales.supported');
    $cur = app()->getLocale();
    [$curName, $dir, $htmlLang] = $locales[$cur];
    $tools = trans('pages.nav');
    $isPlain = $plainPage ?? false;
    $showMeta = ! $isPlain && ToolPages::hasContent($cur);
    $hasGuides = Guides::available($cur);
    // Ads belong on editorial pages: never on 404, legal or navigation pages, and on download pages only if enabled.
    $showAds = $isPlain ? ($adsPage ?? false) : config('services.google.adsense_on_download_pages');
    $languageUrl ??= fn (string $l): string => isset($activeTool) ? ToolPages::url($activeTool, $l) : route('home', $l);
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
<meta name="theme-color" content="#d6249f">
@stack('head')
<link rel="stylesheet" href="{{ asset('assets/bootstrap-3.4.1.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/style.css') }}?v={{ filemtime(public_path('assets/style.css')) }}">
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
@if ($showAds)
<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ $adsenseClient }}" crossorigin="anonymous"></script>
@endif
@endif
</head>
<body>
@if ($gtmId)
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endif
<header class="site-header">
  <div class="container site-bar">
    <a class="site-title" href="{{ route('home', $cur) }}" rel="home"><img src="{{ asset('favicon.svg') }}" alt="" width="32" height="32">SnapInsta.fun</a>
    <nav class="main-navigation" aria-label="{{ __('w_pages') }}">
      <ul>
        @foreach (ToolPages::ids() as $tid)
          <li @class(['active' => ($activeTool ?? null) === $tid])><a href="{{ ToolPages::url($tid, $cur) }}">{{ $tools[$tid] }}</a></li>
        @endforeach
        @if ($hasGuides)
          <li @class(['active' => $inGuides ?? false])><a href="{{ Guides::indexUrl($cur) }}">{{ trans('guides.nav') }}</a></li>
        @endif
        <li><a href="{{ ToolPages::url('about', $cur) }}">{{ trans('info.nav.about') }}</a></li>
      </ul>
    </nav>
    <div class="site-language">
      <label class="sr-only" for="lang">{{ __('w_lang') }}</label>
      <select id="lang" class="form-control input-sm" onchange="location.href=this.value">
        @foreach ($locales as $slug => [$name])
          <option value="{{ $languageUrl($slug) }}" @selected($slug === $cur)>{{ $name }}</option>
        @endforeach
      </select>
    </div>
  </div>
</header>

@unless ($isPlain)
<section class="hero">
  <div class="container">
    <h1>@yield('h1')</h1>
    <p class="hero-lead">@yield('sub')</p>
    <form id="form" class="downloader-form" data-extract="{{ route('extract') }}" data-dl="{{ route('dl') }}" data-lang="{{ $cur }}"
          data-video="{{ __('dl_video') }}" data-photo="{{ __('dl_photo') }}"
          data-searching="{{ __('searching') }}" data-clip="{{ __('clip_err') }}">
      <input id="url" class="form-control input-lg" type="url" required dir="ltr" placeholder="{{ __('ph') }}" autocomplete="off" aria-label="{{ __('ph') }}">
      <button type="button" id="paste" class="btn btn-default btn-lg">{{ __('paste') }}</button>
      <button type="submit" id="go" class="btn btn-primary btn-lg">{{ __('btn') }}</button>
    </form>
    <p id="msg" role="alert"></p>
    <div id="result" class="row"></div>
    <p class="hero-legal">{{ trans('pages.legal') }}</p>
  </div>
</section>
@endunless

<div class="container site-content">
  @hasSection('breadcrumb')
    <ol class="breadcrumb">
      <li><a href="{{ route('home', $cur) }}">{{ trans('pages.home') }}</a></li>
      @isset($crumbParent)
        <li><a href="{{ $crumbParent[1] }}">{{ $crumbParent[0] }}</a></li>
      @endisset
      <li class="active">@yield('breadcrumb')</li>
    </ol>
  @endif

  @yield('before_content')

  <div class="row">
    <main class="col-md-8 content-area" id="main">
      <article>
        @if ($isPlain)
          <header class="entry-header">
            <h1 class="entry-title">@yield('h1')</h1>
            @if (trim($__env->yieldContent('sub')) !== '')
              <p class="entry-meta">@yield('sub')</p>
            @endif
          </header>
        @endif
        <div class="entry-content">
          @yield('content')
        </div>
        @if ($showMeta)
          <p class="entry-meta">{{ __('byline') }} · {{ __('updated', ['date' => Carbon::parse(config('pages.content_updated'))->locale($cur)->isoFormat('LL')]) }}</p>
        @endif
      </article>
    </main>

    <aside class="col-md-4 widget-area" aria-label="{{ trans('pages.related_h') }}">
      @if ($hasGuides)
        <section class="widget">
          <h2 class="widget-title">{{ trans('guides.nav') }}</h2>
          <ul>
            @foreach (Guides::ids() as $gid)
              <li><a href="{{ Guides::url($gid, $cur) }}">{{ trans("guides.items.$gid.h1") }}</a></li>
            @endforeach
          </ul>
        </section>
      @endif

      <section class="widget">
        <h2 class="widget-title">{{ trans('pages.related_h') }}</h2>
        <ul>
          @foreach (ToolPages::ids() as $tid)
            <li><a href="{{ ToolPages::url($tid, $cur) }}">{{ trans('pages.'.$tid.'.h1') }}</a></li>
          @endforeach
        </ul>
      </section>

      <section class="widget">
        <h2 class="widget-title">{{ __('w_about') }}</h2>
        <p>{{ __('w_about_text') }}</p>
        <p><a href="{{ ToolPages::url('about', $cur) }}">{{ trans('info.nav.about') }}</a></p>
      </section>
    </aside>
  </div>
</div>

<footer class="site-footer">
  <div class="container">
    <div class="row">
      <div class="col-sm-4">
        <h2 class="widget-title">{{ __('w_about') }}</h2>
        <p>{{ __('foot') }}</p>
      </div>
      <div class="col-sm-4">
        <h2 class="widget-title">{{ trans('pages.tools_h') }}</h2>
        <ul class="list-unstyled">
          @foreach (ToolPages::ids() as $tid)
            <li><a href="{{ ToolPages::url($tid, $cur) }}">{{ $tools[$tid] }}</a></li>
          @endforeach
          @if ($hasGuides)
            <li><a href="{{ Guides::indexUrl($cur) }}">{{ trans('guides.nav') }}</a></li>
          @endif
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
  </div>
</footer>
@unless ($isPlain)
<script src="{{ asset('assets/app.js') }}?v={{ filemtime(public_path('assets/app.js')) }}"></script>
@endunless
@stack('scripts')
</body>
</html>
