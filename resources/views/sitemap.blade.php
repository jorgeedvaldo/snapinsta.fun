@extends('layouts.app')

@php
    use App\Support\Guides;
    use App\Support\ToolPages;
    $locales = config('locales.supported');
    $cur = app()->getLocale();
    $plainPage = true;
@endphp

@section('title', trans('pages.sitemap').' – SnapInsta.fun')
@section('description', __('desc'))
@section('canonical', route('sitemap.page', $cur))
@section('breadcrumb', trans('pages.sitemap'))
@section('h1', trans('pages.sitemap'))
@section('sub', '')

@push('head')
<meta name="robots" content="noindex,follow">
@endpush

@section('content')
  <h2>{{ trans('pages.tools_h') }}</h2>
  <ul>
    <li><a href="{{ route('home', $cur) }}">{{ __('h1') }}</a></li>
    @foreach (ToolPages::ids() as $tid)
      <li><a href="{{ ToolPages::url($tid, $cur) }}">{{ trans('pages.'.$tid.'.h1') }}</a></li>
    @endforeach
  </ul>

  @if (Guides::available($cur))
    <h2><a href="{{ Guides::indexUrl($cur) }}">{{ trans('guides.nav') }}</a></h2>
    <ul>
      @foreach (Guides::ids() as $gid)
        <li><a href="{{ Guides::url($gid, $cur) }}">{{ trans("guides.items.$gid.h1") }}</a></li>
      @endforeach
    </ul>
  @endif

  <h2>{{ trans('info.nav.about') }}</h2>
  <ul>
    @foreach (ToolPages::infoIds() as $infoId)
      <li><a href="{{ ToolPages::url($infoId, $cur) }}">{{ trans('info.nav.'.$infoId) }}</a></li>
    @endforeach
  </ul>

  <h2>{{ trans('pages.sitemap_languages') }}</h2>
  <ul class="list-inline language-list">
    @foreach ($locales as $slug => [$name])
      @continue($slug === $cur)
      <li><a href="{{ route('home', $slug) }}" lang="{{ $locales[$slug][2] }}">{{ $name }}</a></li>
    @endforeach
  </ul>

  <p><a href="{{ route('sitemap.index') }}">XML Sitemap</a></p>
@endsection
