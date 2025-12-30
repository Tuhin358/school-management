<div class="col-md-6 col-sm-12 mb-3">
  <label for="{{ $name }}">{{ ucwords(str_replace('_', ' ', $name)) }}</label>
  <textarea name="{{ $name }}" id="{{ $name }}" cols="3" rows="3" class="form-control">{{ $value ?? old($name) }}</textarea>
</div>
