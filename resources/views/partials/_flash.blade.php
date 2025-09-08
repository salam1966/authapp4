@if (session('ok'))
  <div class="alert alert-success">{{ session('ok') }}</div>
@endif
@if ($errors->any())
  <div class="alert alert-danger">
    <strong>Validation errors:</strong>
    <ul class="mb-0">
      @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
    </ul>
  </div>
@endif
@if (session('ok'))
  <div class="alert alert-success">{{ session('ok') }}</div>
@endif
@if ($errors->any())
  <div class="alert alert-danger">
    <strong>Validation errors:</strong>
    <ul class="mb-0">
      @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
    </ul>
  </div>
@endif
