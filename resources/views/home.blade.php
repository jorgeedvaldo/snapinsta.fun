@extends('layouts.app')

@php
    use App\Support\ToolPages;
    $locales = config('locales.supported');
    $cur = app()->getLocale();
    $isRich = ToolPages::hasContent($cur);
    $page = $isRich ? trans('pages.homepage') : null;
@endphp

@section('title', $isRich ? $page['title'] : __('title'))
@section('description', $isRich ? $page['desc'] : __('desc'))
@section('canonical', route('home', $cur))
@section('h1', $isRich ? $page['h1'] : __('h1'))
@section('sub', $isRich ? $page['sub'] : __('sub'))

@push('head')
@foreach ($locales as $slug => [$name, $d, $hl])
<link rel="alternate" hreflang="{{ $hl }}" href="{{ route('home', $slug) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ route('home', config('locales.default')) }}">
@if ($isRich)
@include('partials.schema', ['canonical' => route('home', $cur), 'breadcrumbs' => [[trans('pages.home'), route('home', $cur)]]])
@endif
@endpush

@section('content')
  <h2>{{ trans('pages.home_h') }}</h2>
  <div class="list-group">
    @foreach (ToolPages::ids() as $tid)
      <a class="list-group-item" href="{{ ToolPages::url($tid, $cur) }}">
        <h3 class="list-group-item-heading">{{ trans('pages.'.$tid.'.h1') }}</h3>
        <p class="list-group-item-text">{{ trans('pages.'.$tid.'.sub') }}</p>
      </a>
    @endforeach
  </div>

  @if ($isRich)
    @include('partials.page-content')
    <p class="alert alert-info">{{ trans('pages.legal') }}</p>
  @else
    <h2>{{ __('how') }}</h2>
    <ol><li>{{ __('s1') }}</li><li>{{ __('s2') }}</li><li>{{ __('s3') }}</li></ol>
    <h2>{{ __('faq') }}</h2>
    <h3>{{ __('q1') }}</h3><p>{{ __('a1') }}</p>
    <h3>{{ __('q2') }}</h3><p>{{ __('a2') }}</p>
    <h3>{{ __('q3') }}</h3><p>{{ __('a3') }}</p>
  @endif
@endsection
