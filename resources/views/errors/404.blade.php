@php
    // Unknown URLs match no route, so the language comes from the first path segment.
    $segment = request()->segment(1);
    app()->setLocale(array_key_exists((string) $segment, config('locales.supported')) ? $segment : config('locales.default'));
    $plainPage = true;
    $cur = app()->getLocale();
@endphp
@extends('layouts.app')

@section('title', __('nf_h').' – SnapInsta.fun')
@section('description', __('desc'))
@section('canonical', route('home', $cur))
@section('h1', __('nf_h'))
@section('sub', '')

@push('head')
<meta name="robots" content="noindex">
@endpush

@section('content')
  <p class="lead">{{ __('nf_text') }}</p>
  <ul>
    <li><a href="{{ route('home', $cur) }}">{{ trans('pages.home') }}</a></li>
    @if (\App\Support\Guides::available($cur))
      <li><a href="{{ \App\Support\Guides::indexUrl($cur) }}">{{ trans('guides.nav') }}</a></li>
    @endif
    <li><a href="{{ route('sitemap.page', $cur) }}">{{ trans('pages.sitemap') }}</a></li>
    <li><a href="{{ \App\Support\ToolPages::url('contact', $cur) }}">{{ trans('info.nav.contact') }}</a></li>
  </ul>
@endsection
