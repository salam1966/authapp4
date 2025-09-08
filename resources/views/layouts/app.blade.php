<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Fleet Admin')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}">Fleet Admin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topnav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="topnav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a href="{{ route('vehicles.index') }}" class="nav-link">Vehicles</a></li>
      </ul>
      <ul class="navbar-nav ms-auto">
        @auth
          <li class="nav-item me-2 mt-2 mt-lg-0 text-light">Hi, {{ auth()->user()->name }}</li>
          <li class="nav-item">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="btn btn-outline-light btn-sm">Logout</button>
            </form>
          </li>
        @else
          <li class="nav-item"><a href="{{ route('login') }}" class="btn btn-light btn-sm">Login</a></li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

@once

@include('partials._flash')

@endonce


<div class="container">
  @yield('content')
</div>
@stack('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
