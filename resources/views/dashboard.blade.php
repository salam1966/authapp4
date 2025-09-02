<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h2 class="mb-0">Dashboard</h2>
      <small class="text-muted">
        Logged in as <strong>{{ auth()->user()->name }}</strong>
        (role: <strong>{{ ucfirst(auth()->user()->role) }}</strong>)
      </small>
    </div>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="btn btn-outline-danger btn-sm">Log out</button>
    </form>
  </div>

  <div class="card">
    <div class="card-body">
      <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Name / Email</th>
            <th>Role</th>
            <th>Joined</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($users as $u)
            <tr>
              <td>{{ $u->id }}</td>
              <td>
                <div class="fw-semibold">{{ $u->name }}</div>
                <div class="text-muted small">{{ $u->email }}</div>
              </td>
              <td>
                <span class="badge 
                  @if($u->role==='director') bg-danger
                  @elseif($u->role==='supervisor') bg-warning text-dark
                  @else bg-secondary
                  @endif">
                  {{ ucfirst($u->role) }}
                </span>
              </td>
              <td>{{ $u->created_at?->format('Y-m-d') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center">No users found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
