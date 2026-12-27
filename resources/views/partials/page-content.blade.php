{{-- Rich page body shared by the home page and the tool pages. Expects $page (array). --}}
@php
    $sections = [['how', trans('pages.how_h')]];
    $isHome = request()->routeIs('home');
    if ($isHome && ($page['devices'] ?? false)) {
        $sections[] = ['devices', trans('pages.devices_h')];
    }
    $sections[] = ['features', trans('pages.features_h')];
    $sections[] = ['uses', trans('pages.uses_h')];
    foreach ($page['articles'] ?? [] as $index => [$heading]) {
        $sections[] = ['article-'.($index + 1), $heading];
    }
    $sections[] = ['tips', trans('pages.tips_h')];
    $sections[] = ['faq', trans('pages.faq_h')];
@endphp

@foreach ($page['intro'] as $index => $paragraph)
  <p @class(['lead' => $index === 0])>{{ $paragraph }}</p>
@endforeach

<nav class="toc" aria-label="{{ __('toc') }}">
  <strong>{{ __('toc') }}</strong>
  <ol>
    @foreach ($sections as [$anchor, $heading])
      <li><a href="#{{ $anchor }}">{{ $heading }}</a></li>
    @endforeach
  </ol>
</nav>

<h2 id="how">{{ trans('pages.how_h') }}</h2>
<ol>@foreach ($page['steps'] as $step)<li>{{ $step }}</li>@endforeach</ol>

{{-- The device guides are identical for every tool, so they live on the home page only. --}}
@if (($page['devices'] ?? false) && ! $isHome)
  <p><a href="{{ route('home', app()->getLocale()) }}#devices">{{ trans('pages.devices_h') }}</a></p>
@elseif ($page['devices'] ?? false)
  <h2 id="devices">{{ trans('pages.devices_h') }}</h2>
  @foreach (trans('pages.devices') as [$device, $deviceSteps])
    <h3>{{ $device }}</h3>
    <ol>@foreach ($deviceSteps as $step)<li>{{ $step }}</li>@endforeach</ol>
  @endforeach
@endif

<h2 id="features">{{ trans('pages.features_h') }}</h2>
@foreach ($page['features'] as [$title, $text])
  <h3>{{ $title }}</h3>
  <p>{{ $text }}</p>
@endforeach

<h2 id="uses">{{ trans('pages.uses_h') }}</h2>
<ul>
  @foreach ($page['uses'] as [$title, $text])
    <li><strong>{{ $title }}.</strong> {{ $text }}</li>
  @endforeach
</ul>

@foreach ($page['articles'] ?? [] as $index => [$heading, $paragraphs])
  <h2 id="article-{{ $index + 1 }}">{{ $heading }}</h2>
  @foreach ($paragraphs as $paragraph)<p>{{ $paragraph }}</p>@endforeach
@endforeach

<h2 id="tips">{{ trans('pages.tips_h') }}</h2>
<ul>@foreach ($page['tips'] as $tip)<li>{{ $tip }}</li>@endforeach</ul>

<h2 id="faq">{{ trans('pages.faq_h') }}</h2>
<div class="faq">
  @foreach ($page['faq'] as [$question, $answer])
    <h3>{{ $question }}</h3>
    <p>{{ $answer }}</p>
  @endforeach
</div>
