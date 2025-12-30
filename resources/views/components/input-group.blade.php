<div class="col-md-6 col-sm-12 mb-3">
  <label for="{{ $name }}">{{ ucwords(str_replace('_', ' ', $name)) }}</label>
  <input type="{{ $type ?? 'text' }}" name="{{ $name }}" id="{{ $name }}" value="{{ $value ?? old($name) }}" class="form-control">
</div>
