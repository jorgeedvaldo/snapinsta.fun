{{-- Cards linking to guides. Expects $guideIds (list) and $heading (h2 or h3). --}}
@php
    use App\Support\Guides;
@endphp
<div class="cards">
  @foreach ($guideIds as $guideId)
    <a class="card-link" href="{{ Guides::url($guideId, app()->getLocale()) }}">
      <{{ $heading }} class="card-title">{{ trans("guides.items.$guideId.h1") }}</{{ $heading }}>
      <p>{{ trans("guides.items.$guideId.desc") }}</p>
      @if (Guides::hasTool($guideId))
        <span class="tag">{{ trans('guides.has_tool') }}</span>
      @endif
    </a>
  @endforeach
</div>
