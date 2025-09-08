{{-- resources/views/partials/_flash.blade.php --}}
@php
  $success = session()->pull('success');  // consume the key once
  $error   = session()->pull('error');
  $warning = session()->pull('warning');
  $info    = session()->pull('info');
@endphp

@if ($success)
  <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
    {{ $success }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if ($error)
  <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
    {{ $error }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if ($warning)
  <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert">
    {{ $warning }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if ($info)
  <div class="alert alert-info alert-dismissible fade show mb-3" role="alert">
    {{ $info }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if ($errors->any())
  <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
    <strong>There were some problems with your input:</strong>
    <ul class="mb-0">
      @foreach ($errors->all() as $e)
        <li>{{ $e }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif
