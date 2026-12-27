@extends('layouts.app')

@php
    use App\Support\ToolPages;
    $cur = app()->getLocale();
    $activeTool = $id;
    $plainPage = ! ToolPages::hasForm($id);
    $adsPage = $plainPage && ToolPages::hasContent($cur);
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

  @if ($plainPage)
    <p class="alert alert-info">{{ trans('pages.legal') }}</p>
  @endif
@endsection
