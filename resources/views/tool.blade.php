@extends('layouts.app')

@php
    use App\Support\ToolPages;
    $cur = app()->getLocale();
    $activeTool = $id;
    $indexable = ToolPages::hasContent($cur);
    $canonical = ToolPages::url($id, $cur);
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => trans('pages.home'), 'item' => route('home', $cur)],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $page['h1'], 'item' => $canonical],
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => collect($page['faq'])->map(fn ($f) => [
                    '@type' => 'Question', 'name' => $f[0],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
                ])->all(),
            ],
            [
                '@type' => 'HowTo',
                'name' => $page['h1'],
                'step' => collect($page['steps'])->map(fn ($s, $i) => ['@type' => 'HowToStep', 'position' => $i + 1, 'text' => $s])->all(),
            ],
            [
                '@type' => 'WebApplication',
                'name' => $page['h1'],
                'url' => $canonical,
                'applicationCategory' => 'MultimediaApplication',
                'operatingSystem' => 'Any',
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
            ],
        ],
    ];
@endphp

@section('title', $page['title'])
@section('description', $page['desc'])
@section('canonical', $canonical)
@section('h1', $page['h1'])
@section('sub', $page['sub'])

@push('head')
@unless ($indexable)
<meta name="robots" content="noindex,follow">
@endunless
@foreach (config('pages.content_locales') as $l)
<link rel="alternate" hreflang="{{ config("locales.supported.$l.2") }}" href="{{ ToolPages::url($id, $l) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ ToolPages::url($id, 'en') }}">
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
<article class="how">
  <nav class="crumbs" aria-label="breadcrumb">
    <a href="{{ route('home', $cur) }}">{{ trans('pages.home') }}</a> › <span>{{ $page['h1'] }}</span>
  </nav>

  @foreach ($page['intro'] as $p)<p>{{ $p }}</p>@endforeach

  <h2>{{ trans('pages.how_h') }}</h2>
  <ol>@foreach ($page['steps'] as $s)<li>{{ $s }}</li>@endforeach</ol>

  <h2>{{ trans('pages.features_h') }}</h2>
  <div class="grid">
    @foreach ($page['features'] as [$t, $d])<div class="box"><h3>{{ $t }}</h3><p>{{ $d }}</p></div>@endforeach
  </div>

  <h2>{{ trans('pages.uses_h') }}</h2>
  <div class="grid">
    @foreach ($page['uses'] as [$t, $d])<div class="box"><h3>{{ $t }}</h3><p>{{ $d }}</p></div>@endforeach
  </div>

  <h2>{{ trans('pages.tips_h') }}</h2>
  <ul>@foreach ($page['tips'] as $t)<li>{{ $t }}</li>@endforeach</ul>

  <h2>{{ trans('pages.faq_h') }}</h2>
  @foreach ($page['faq'] as [$q, $a])<details><summary>{{ $q }}</summary><p>{{ $a }}</p></details>@endforeach

  <h2>{{ trans('pages.related_h') }}</h2>
  <div class="tools">
    @foreach (ToolPages::ids() as $tid)
      @continue($tid === $id)
      <a class="tool" href="{{ ToolPages::url($tid, $cur) }}">
        <strong>{{ trans('pages.'.$tid.'.h1') }}</strong>
        <span>{{ trans('pages.'.$tid.'.sub') }}</span>
      </a>
    @endforeach
  </div>

  <p class="legal">{{ trans('pages.legal') }}</p>
</article>
@endsection
