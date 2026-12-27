@php
    $t = trans('guides.resizer');
    $dimensions = ['portrait' => '1080x1350', 'tall' => '1080x1440', 'square' => '1080x1080', 'landscape' => '1080x566', 'story' => '1080x1920'];
@endphp
<section class="tool-box" id="resizer" aria-label="{{ $t['h'] }}" data-error="{{ $t['error'] }}" data-small="{{ $t['small'] }}">
  <h3>{{ $t['h'] }}</h3>
  <p>{{ $t['text'] }}</p>
  <div class="form-group">
    <label for="rs-file">{{ $t['file'] }}</label>
    <input type="file" id="rs-file" accept="image/*">
  </div>
  <div class="row">
    <div class="form-group col-sm-6">
      <label for="rs-format">{{ $t['format'] }}</label>
      <select id="rs-format" class="form-control">
        @foreach ($t['formats'] as $key => $label)
          <option value="{{ $dimensions[$key] }}">{{ $label }} ({{ str_replace('x', ' × ', $dimensions[$key]) }})</option>
        @endforeach
      </select>
    </div>
    <div class="form-group col-sm-6">
      <label for="rs-fit">{{ $t['fit'] }}</label>
      <select id="rs-fit" class="form-control">
        <option value="crop">{{ $t['crop'] }}</option>
        <option value="pad">{{ $t['pad'] }}</option>
      </select>
    </div>
  </div>
  <p id="rs-message" class="help-block" role="status"></p>
  <div id="rs-output" hidden>
    <div class="form-group" id="rs-position-group">
      <label for="rs-position">{{ $t['position'] }}</label>
      <input type="range" id="rs-position" min="0" max="100" value="50">
    </div>
    <canvas id="rs-canvas" role="img" aria-label="{{ $t['preview'] }}"></canvas>
    <p><button type="button" id="rs-save" class="btn btn-primary">{{ $t['save'] }}</button></p>
  </div>
</section>
