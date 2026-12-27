@extends('layouts.app')

@php
    use App\Support\Guides;
    $cur = app()->getLocale();
    $plainPage = true;
    $inGuides = true;
    $languageUrl = fn (string $l): string => Guides::available($l) ? Guides::indexUrl($l) : route('home', $l);
@endphp

@section('title', trans('guides.title'))
@section('description', trans('guides.desc'))
@section('canonical', Guides::indexUrl($cur))
@section('breadcrumb', trans('guides.nav'))
@section('h1', trans('guides.h1'))
@section('sub', trans('guides.sub'))

@push('head')
@foreach (Guides::locales() as $l)
<link rel="alternate" hreflang="{{ config("locales.supported.$l.2") }}" href="{{ Guides::indexUrl($l) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ Guides::indexUrl('en') }}">
@endpush

@section('content')
  @include('partials.guide-cards', ['guideIds' => Guides::ids(), 'heading' => 'h2'])
@endsection
