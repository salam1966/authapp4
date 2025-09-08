@extends('layouts.app')

@section('content')
@include('partials._flash')

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4">Fuel Transactions</h1>
  @can('create', App\Models\FuelTransaction::class)
    <a href="{{ route('fuel-transactions.create') }}" class="btn btn-sm btn-primary">New Transaction</a>
  @endcan
</div>

<form method="GET" class="row g-2 mb-3">
  <div class="col-auto">
    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
      <option value="">All statuses</option>
      @foreach (['draft','submitted','approved_supervisor','approved_director','rejected','paid'] as $st)
        <option value="{{ $st }}" @selected(request('status')===$st)>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
      @endforeach
    </select>
  </div>
</form>

<div class="table-responsive">
<table class="table table-sm align-middle">
  <thead>
    <tr>
      <th>Date</th>
      <th>Vehicle</th>
      <th>Initiator</th>
      <th>Fuel</th>
      <th>Litres</th>
      <th>Rate</th>
      <th>Amount</th>
      <th>Status</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    @forelse ($tx as $row)
      <tr>
        <td>{{ \Illuminate\Support\Carbon::parse($row->tx_date)->toFormattedDateString() }}</td>
        <td>{{ $row->vehicle->registration_no ?? '—' }}</td>
        <td>{{ $row->initiator->name ?? '—' }}</td>
        <td>{{ $row->fuel_type }}</td>
        <td>{{ number_format($row->litres,3) }}</td>
        <td>{{ number_format($row->rate_per_litre,2) }}</td>
        <td><strong>{{ number_format($row->amount,2) }}</strong></td>
        <td>@include('partials._status_badge', ['status' => $row->status])</td>
        <td class="text-end">
          <a href="{{ route('fuel-transactions.show',$row) }}" class="btn btn-sm btn-outline-secondary">View</a>
          @can('update', $row)
            <a href="{{ route('fuel-transactions.edit',$row) }}" class="btn btn-sm btn-outline-primary">Edit</a>
          @endcan
        </td>
      </tr>
    @empty
      <tr><td colspan="9" class="text-muted">No transactions yet.</td></tr>
    @endforelse
  </tbody>
</table>
</div>

{{ $tx->withQueryString()->links() }}
@endsection
