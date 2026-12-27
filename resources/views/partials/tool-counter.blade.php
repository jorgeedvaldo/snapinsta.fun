@php
    $t = trans('guides.counter');
@endphp
<section class="tool-box" id="counter" aria-label="{{ $t['h'] }}">
  <h3>{{ $t['h'] }}</h3>
  <p>{{ $t['text'] }}</p>
  <div class="form-group">
    <label for="cc-text">{{ $t['label'] }}</label>
    <textarea id="cc-text" class="form-control" rows="6"></textarea>
  </div>
  <dl class="stats">
    @foreach (['chars', 'words', 'hashtags', 'mentions'] as $stat)
      <div><dt>{{ $t[$stat] }}</dt><dd id="cc-{{ $stat }}">0</dd></div>
    @endforeach
  </dl>
  <p id="cc-over" class="text-danger" role="status" data-text="{{ $t['over'] }}"></p>
  <p class="help-block">{{ $t['preview'] }}</p>
  <p id="cc-preview" class="caption-preview"></p>
</section>
