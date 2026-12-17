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
@section('breadcrumb', $page['h1'])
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
  @include('partials.page-content')

  <h2>{{ trans('pages.related_h') }}</h2>
  <div class="list-group">
    @foreach (ToolPages::ids() as $tid)
      @continue($tid === $id)
      <a class="list-group-item" href="{{ ToolPages::url($tid, $cur) }}">
        <h3 class="list-group-item-heading">{{ trans('pages.'.$tid.'.h1') }}</h3>
        <p class="list-group-item-text">{{ trans('pages.'.$tid.'.sub') }}</p>
      </a>
    @endforeach
  </div>

  <p class="alert alert-info">{{ trans('pages.legal') }}</p>
@endsection
