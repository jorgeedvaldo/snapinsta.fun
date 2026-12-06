@extends('layouts.app')

@php
    use App\Support\ToolPages;
    $cur = app()->getLocale();
    $plainPage = true;
    $canonical = ToolPages::url($id, $cur);
@endphp

@section('title', $page['title'])
@section('description', $page['desc'])
@section('canonical', $canonical)
@section('h1', $page['h1'])
@section('sub', in_array($id, ['privacy', 'terms', 'dmca'], true) ? trans('info.updated', ['date' => \Illuminate\Support\Carbon::parse(config('pages.legal_updated'))->locale($cur)->isoFormat('LL')]) : '')

@push('head')
@unless (ToolPages::hasContent($cur))
<meta name="robots" content="noindex,follow">
@endunless
@foreach (config('pages.content_locales') as $l)
<link rel="alternate" hreflang="{{ config("locales.supported.$l.2") }}" href="{{ ToolPages::url($id, $l) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ ToolPages::url($id, 'en') }}">
@endpush

@section('content')
<article class="how">
  <nav class="crumbs" aria-label="breadcrumb">
    <a href="{{ route('home', $cur) }}">{{ trans('pages.home') }}</a> › <span>{{ $page['h1'] }}</span>
  </nav>

  @foreach ($page['sections'] as [$heading, $paragraphs])
    <h2>{{ $heading }}</h2>
    @foreach ($paragraphs as $paragraph)<p>{{ $paragraph }}</p>@endforeach
  @endforeach

  <p class="legal"><a href="mailto:{{ config('services.contact_email') }}">{{ config('services.contact_email') }}</a></p>
</article>
@endsection
