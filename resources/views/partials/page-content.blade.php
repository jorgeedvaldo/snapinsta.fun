{{-- Rich page body shared by the home page and the tool pages. Expects $page (array). --}}
@foreach ($page['intro'] as $paragraph)
  <p>{{ $paragraph }}</p>
@endforeach

<h2>{{ trans('pages.how_h') }}</h2>
<ol>@foreach ($page['steps'] as $step)<li>{{ $step }}</li>@endforeach</ol>

@if ($page['devices'] ?? false)
  <h2>{{ trans('pages.devices_h') }}</h2>
  <div class="grid">
    @foreach (trans('pages.devices') as [$device, $deviceSteps])
      <div class="box">
        <h3>{{ $device }}</h3>
        <ol>@foreach ($deviceSteps as $step)<li>{{ $step }}</li>@endforeach</ol>
      </div>
    @endforeach
  </div>
@endif

<h2>{{ trans('pages.features_h') }}</h2>
<div class="grid">
  @foreach ($page['features'] as [$title, $text])<div class="box"><h3>{{ $title }}</h3><p>{{ $text }}</p></div>@endforeach
</div>

<h2>{{ trans('pages.uses_h') }}</h2>
<div class="grid">
  @foreach ($page['uses'] as [$title, $text])<div class="box"><h3>{{ $title }}</h3><p>{{ $text }}</p></div>@endforeach
</div>

@foreach ($page['articles'] ?? [] as [$heading, $paragraphs])
  <h2>{{ $heading }}</h2>
  @foreach ($paragraphs as $paragraph)<p>{{ $paragraph }}</p>@endforeach
@endforeach

<h2>{{ trans('pages.tips_h') }}</h2>
<ul>@foreach ($page['tips'] as $tip)<li>{{ $tip }}</li>@endforeach</ul>

<h2>{{ trans('pages.faq_h') }}</h2>
@foreach ($page['faq'] as [$question, $answer])<details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>@endforeach
