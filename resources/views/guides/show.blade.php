@extends('layouts.app')

@php
    use App\Support\Guides;
    use Illuminate\Support\Carbon;
    $cur = app()->getLocale();
    $plainPage = true;
    $inGuides = true;
    $adsPage = true;
    $canonical = Guides::url($id, $cur);
    $crumbParent = [trans('guides.nav'), Guides::indexUrl($cur)];
    $languageUrl = fn (string $l): string => Guides::available($l) ? Guides::url($id, $l) : route('home', $l);
    $published = config('pages.guides_published');
    $ids = Guides::ids();
    $position = array_search($id, $ids, true);
    $nextIds = array_slice([...array_slice($ids, $position + 1), ...array_slice($ids, 0, $position)], 0, 2);
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Article',
                'headline' => $guide['h1'],
                'description' => $guide['desc'],
                'inLanguage' => config("locales.supported.$cur.2"),
                'datePublished' => $published,
                'mainEntityOfPage' => $canonical,
                'author' => ['@type' => 'Organization', 'name' => 'SnapInsta.fun', 'url' => route('home', $cur)],
                'publisher' => ['@type' => 'Organization', 'name' => 'SnapInsta.fun', 'logo' => ['@type' => 'ImageObject', 'url' => asset('icon-512.png')]],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => trans('pages.home'), 'item' => route('home', $cur)],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $crumbParent[0], 'item' => $crumbParent[1]],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $guide['h1'], 'item' => $canonical],
                ],
            ],
        ],
    ];
@endphp

@section('title', $guide['title'])
@section('description', $guide['desc'])
@section('canonical', $canonical)
@section('breadcrumb', $guide['h1'])
@section('h1', $guide['h1'])
@section('sub', __('byline').' · '.trans('guides.published', ['date' => Carbon::parse($published)->locale($cur)->isoFormat('LL')]))

@push('head')
@foreach (Guides::locales() as $l)
<link rel="alternate" hreflang="{{ config("locales.supported.$l.2") }}" href="{{ Guides::url($id, $l) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ Guides::url($id, 'en') }}">
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@if (Guides::hasTool($id))
@push('scripts')
<script src="{{ asset('assets/guides.js') }}?v={{ filemtime(public_path('assets/guides.js')) }}"></script>
@endpush
@endif

@section('content')
  <p class="lead">{{ $guide['lead'] }}</p>

  <nav class="toc" aria-label="{{ __('toc') }}">
    <strong>{{ __('toc') }}</strong>
    <ol>
      @foreach ($guide['sections'] as $index => [$heading])
        <li><a href="#section-{{ $index + 1 }}">{{ $heading }}</a></li>
      @endforeach
    </ol>
  </nav>

  @foreach ($guide['sections'] as $index => [$heading, $blocks])
    <h2 id="section-{{ $index + 1 }}">{{ $heading }}</h2>
    @foreach ($blocks as $block)
      @if (is_string($block))
        <p>{{ $block }}</p>
      @elseif (isset($block['ul']))
        <ul>@foreach ($block['ul'] as $item)<li>{{ $item }}</li>@endforeach</ul>
      @elseif (isset($block['ol']))
        <ol>@foreach ($block['ol'] as $item)<li>{{ $item }}</li>@endforeach</ol>
      @elseif (isset($block['quote']))
        <blockquote>{{ $block['quote'] }}</blockquote>
      @elseif (isset($block['table']))
        <div class="table-responsive">
          <table class="table">
            <thead><tr>@foreach ($block['table'][0] as $cell)<th scope="col">{{ $cell }}</th>@endforeach</tr></thead>
            <tbody>
              @foreach ($block['table'][1] as $row)
                <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @elseif (isset($block['tool']))
        @include('partials.tool-'.$block['tool'])
      @endif
    @endforeach
  @endforeach

  @isset($guide['links'])
    <h2>{{ trans('guides.sources') }}</h2>
    <ul>
      @foreach ($guide['links'] as [$label, $url])
        <li><a href="{{ $url }}" rel="noopener" target="_blank">{{ $label }}</a></li>
      @endforeach
    </ul>
  @endisset

  <h2>{{ trans('guides.more') }}</h2>
  @include('partials.guide-cards', ['guideIds' => $nextIds, 'heading' => 'h3'])
@endsection
