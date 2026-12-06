@extends('layouts.app')

@php
    use App\Support\ToolPages;
    $cur = app()->getLocale();
    $activeTool = $id;
    $canonical = ToolPages::url($id, $cur);
@endphp

@section('title', $page['title'])
@section('description', $page['desc'])
@section('canonical', $canonical)
@section('h1', $page['h1'])
@section('sub', $page['sub'])

@push('head')
@unless (ToolPages::hasContent($cur))
<meta name="robots" content="noindex,follow">
@endunless
@foreach (config('pages.content_locales') as $l)
<link rel="alternate" hreflang="{{ config("locales.supported.$l.2") }}" href="{{ ToolPages::url($id, $l) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ ToolPages::url($id, 'en') }}">
@include('partials.schema', ['breadcrumbs' => [[trans('pages.home'), route('home', $cur)], [$page['h1'], $canonical]]])
@endpush

@section('content')
<article class="how">
  <nav class="crumbs" aria-label="breadcrumb">
    <a href="{{ route('home', $cur) }}">{{ trans('pages.home') }}</a> › <span>{{ $page['h1'] }}</span>
  </nav>

  @include('partials.page-content')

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
