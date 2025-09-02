<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Users Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Users Management</h2>
        <small class="text-muted">
            Logged in as <strong>{{ auth()->user()->name }}</strong>
            (role: <strong>{{ ucfirst(auth()->user()->role) }}</strong>)
        </small>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.users.create') }}" class="btn btn-success btn-sm">+ Create User</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">Log out</button>
        </form>
    </div>
</div>

  {{-- Flash messages --}}
  @if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="card">
    <div class="card-body">
      <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Name / Email</th>
            <th>Role</th>
            <th>Joined</th>
            <th class="text-end">Actions</th>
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
            <td class="text-end">
              <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-primary">Edit</a>

              <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Delete this user?');">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center">No users found.</td>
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
