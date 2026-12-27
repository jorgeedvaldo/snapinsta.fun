@extends('layouts.app')

@php
    use App\Support\ToolPages;
    use Illuminate\Support\Carbon;
    $cur = app()->getLocale();
    $plainPage = true;
    $languageUrl = fn (string $l): string => ToolPages::url($id, $l);
    $canonical = ToolPages::url($id, $cur);
@endphp

@section('title', $page['title'])
@section('description', $page['desc'])
@section('canonical', $canonical)
@section('breadcrumb', $page['h1'])
@section('h1', $page['h1'])
@section('sub', in_array($id, ['privacy', 'terms', 'dmca'], true) ? trans('info.updated', ['date' => Carbon::parse(config('pages.legal_updated'))->locale($cur)->isoFormat('LL')]) : '')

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
  @foreach ($page['sections'] as [$heading, $paragraphs])
    <h2>{{ $heading }}</h2>
    @foreach ($paragraphs as $paragraph)<p>{{ $paragraph }}</p>@endforeach
  @endforeach

  @if ($id === 'contact')
    @include('partials.contact-form')
  @endif

  <p class="well well-sm"><a href="mailto:{{ config('services.contact_email') }}">{{ config('services.contact_email') }}</a></p>
@endsection
