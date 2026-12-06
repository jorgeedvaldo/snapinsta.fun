@extends('layouts.app')

@php
    use App\Support\ToolPages;
    $locales = config('locales.supported');
    $cur = app()->getLocale();
@endphp

@section('title', trans('pages.sitemap').' – SnapInsta.fun')
@section('description', __('desc'))
@section('canonical', route('sitemap.page', $cur))
@section('h1', trans('pages.sitemap'))
@section('sub', __('sub'))

@push('head')
<meta name="robots" content="noindex,follow">
@endpush

@section('content')
<article class="how">
  <nav class="crumbs" aria-label="breadcrumb">
    <a href="{{ route('home', $cur) }}">{{ trans('pages.home') }}</a> › <span>{{ trans('pages.sitemap') }}</span>
  </nav>

  <h2>{{ trans('pages.tools_h') }}</h2>
  <ul>
    <li><a href="{{ route('home', $cur) }}">{{ __('h1') }}</a></li>
    @foreach (ToolPages::ids() as $tid)
      <li><a href="{{ ToolPages::url($tid, $cur) }}">{{ trans('pages.'.$tid.'.h1') }}</a></li>
    @endforeach
  </ul>

  <h2>{{ trans('info.nav.about') }}</h2>
  <ul>
    @foreach (ToolPages::infoIds() as $infoId)
      <li><a href="{{ ToolPages::url($infoId, $cur) }}">{{ trans('info.nav.'.$infoId) }}</a></li>
    @endforeach
  </ul>

  <h2>{{ trans('pages.sitemap_languages') }}</h2>
  <div class="tools">
    @foreach ($locales as $slug => [$name])
      @continue($slug === $cur)
      <a class="tool" href="{{ route('home', $slug) }}" lang="{{ $locales[$slug][2] }}"><strong>{{ $name }}</strong></a>
    @endforeach
  </div>

  <p class="legal"><a href="{{ route('sitemap.index') }}">XML Sitemap</a></p>
</article>
@endsection
