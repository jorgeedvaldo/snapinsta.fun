@extends('layouts.app')

@php
    use App\Support\Guides;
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

@section('before_content')
  @if (Guides::available($cur))
    <section class="home-section">
      <h2>{{ trans('guides.home_h') }}</h2>
      <p class="section-lead">{{ trans('guides.home_text') }}</p>
      @include('partials.guide-cards', ['guideIds' => array_slice(Guides::ids(), 0, 6), 'heading' => 'h3'])
      <p><a class="btn btn-default" href="{{ Guides::indexUrl($cur) }}">{{ trans('guides.all') }}</a></p>
    </section>
  @endif
  <section class="home-section">
    <h2>{{ trans('pages.home_h') }}</h2>
    <div class="cards">
      @foreach (ToolPages::ids() as $tid)
        <a class="card-link" href="{{ ToolPages::url($tid, $cur) }}">
          <h3 class="card-title">{{ trans('pages.'.$tid.'.h1') }}</h3>
          <p>{{ trans('pages.'.$tid.'.sub') }}</p>
        </a>
      @endforeach
    </div>
  </section>
@endsection

@section('content')
  @if ($isRich)
    @include('partials.page-content')
  @else
    <h2>{{ __('how') }}</h2>
    <ol><li>{{ __('s1') }}</li><li>{{ __('s2') }}</li><li>{{ __('s3') }}</li></ol>
    <h2>{{ __('faq') }}</h2>
    <h3>{{ __('q1') }}</h3><p>{{ __('a1') }}</p>
    <h3>{{ __('q2') }}</h3><p>{{ __('a2') }}</p>
    <h3>{{ __('q3') }}</h3><p>{{ __('a3') }}</p>
  @endif
@endsection
