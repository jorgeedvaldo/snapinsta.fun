@php
    use App\Http\Requests\ContactMessageRequest;
    use App\Support\ToolPages;
    $fieldError = fn (string $field): bool => $errors->has($field);
@endphp
<section class="contact-form" id="contact-form">
  <h2>{{ __('form_h') }}</h2>

  @if (session('contact_sent'))
    <div class="alert alert-success" role="status">{{ __('form_ok') }}</div>
  @else
    @error('form')
      <div class="alert alert-danger" role="alert">{{ $message }}</div>
    @enderror

    <form method="post" action="{{ route('contact.send', ['locale' => app()->getLocale(), 'slug' => ToolPages::slug('contact', app()->getLocale())]) }}" novalidate>
      @csrf
      <div class="row">
        <div @class(['form-group col-sm-6', 'has-error' => $fieldError('name')])>
          <label for="cf-name">{{ __('form_name') }}</label>
          <input type="text" class="form-control" id="cf-name" name="name" value="{{ old('name') }}" maxlength="100" required autocomplete="name">
          @error('name')<span class="help-block">{{ $message }}</span>@enderror
        </div>
        <div @class(['form-group col-sm-6', 'has-error' => $fieldError('email')])>
          <label for="cf-email">{{ __('form_email') }}</label>
          <input type="email" class="form-control" id="cf-email" name="email" value="{{ old('email') }}" maxlength="150" required autocomplete="email">
          @error('email')<span class="help-block">{{ $message }}</span>@enderror
        </div>
      </div>
      <div @class(['form-group', 'has-error' => $fieldError('topic')])>
        <label for="cf-topic">{{ __('form_topic') }}</label>
        <select class="form-control" id="cf-topic" name="topic" required>
          @foreach (ContactMessageRequest::TOPICS as $topic)
            <option value="{{ $topic }}" @selected(old('topic', 'support') === $topic)>{{ __("form_topic_$topic") }}</option>
          @endforeach
        </select>
        @error('topic')<span class="help-block">{{ $message }}</span>@enderror
      </div>
      <div @class(['form-group', 'has-error' => $fieldError('message')])>
        <label for="cf-message">{{ __('form_message') }}</label>
        <textarea class="form-control" id="cf-message" name="message" rows="6" minlength="10" maxlength="5000" required>{{ old('message') }}</textarea>
        @error('message')<span class="help-block">{{ $message }}</span>@enderror
      </div>
      <div class="contact-hp" aria-hidden="true">
        <label for="cf-website">Website</label>
        <input type="text" id="cf-website" name="website" value="" tabindex="-1" autocomplete="off">
      </div>
      <button type="submit" class="btn btn-primary">{{ __('form_send') }}</button>
      <p class="help-block contact-notice">{{ __('form_notice') }}</p>
    </form>
  @endif
</section>
