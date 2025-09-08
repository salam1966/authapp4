@extends('layouts.app')

@section('content')
@include('partials._flash')

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4">Fuel Transaction #{{ $tx->id }}</h1>
  <div>@include('partials._status_badge', ['status' => $tx->status])</div>
</div>

<div class="card mb-3">
  <div class="card-body">
    <dl class="row mb-0">
      <dt class="col-sm-3">Date</dt>
      <dd class="col-sm-9">{{ $tx->tx_date->toFormattedDateString() }}</dd>

      <dt class="col-sm-3">Vehicle</dt>
      <dd class="col-sm-9">{{ $tx->vehicle->registration_no ?? '—' }} ({{ $tx->vehicle->model ?? '—' }})</dd>

      <dt class="col-sm-3">Initiator</dt>
      <dd class="col-sm-9">{{ $tx->initiator->name ?? '—' }}</dd>

      <dt class="col-sm-3">Fuel / Odo</dt>
      <dd class="col-sm-9">{{ $tx->fuel_type }} / {{ number_format($tx->odometer) }} km</dd>

      <dt class="col-sm-3">Litres × Rate</dt>
      <dd class="col-sm-9">{{ number_format($tx->litres,3) }} × {{ number_format($tx->rate_per_litre,2) }}</dd>

      <dt class="col-sm-3">Amount</dt>
      <dd class="col-sm-9"><strong>{{ number_format($tx->amount,2) }}</strong></dd>

      <dt class="col-sm-3">Payment Method</dt>
      <dd class="col-sm-9">{{ strtoupper($tx->payment_method) }}</dd>

      @if($tx->payment_ref)
        <dt class="col-sm-3">Payment Ref</dt>
        <dd class="col-sm-9">{{ $tx->payment_ref }}</dd>
      @endif

      @if($tx->payer_phone)
        <dt class="col-sm-3">Payer Phone</dt>
        <dd class="col-sm-9">{{ $tx->payer_phone }}</dd>
      @endif

      @if($tx->attachment_path)
        <dt class="col-sm-3">Attachment</dt>
        <dd class="col-sm-9"><code>{{ $tx->attachment_path }}</code></dd>
      @endif

      @if($tx->reject_reason)
        <dt class="col-sm-3 text-danger">Reject Reason</dt>
        <dd class="col-sm-9 text-danger">{{ $tx->reject_reason }}</dd>
      @endif
    </dl>
  </div>
</div>

<div class="d-flex gap-2">
  @can('update', $tx)
    <a class="btn btn-outline-primary" href="{{ route('fuel-transactions.edit', $tx) }}">Edit</a>
  @endcan

  @can('submit', $tx)
    <form method="POST" action="{{ route('fuel-transactions.submit', $tx) }}">
      @csrf
      <button class="btn btn-success">Submit for Approval</button>
    </form>
  @endcan

  @can('approveAsSupervisor', $tx)
    <form method="POST" action="{{ route('fuel-transactions.approveSupervisor', $tx) }}">
      @csrf
      <button class="btn btn-primary">Approve (Supervisor)</button>
    </form>
    <form method="POST" action="{{ route('fuel-transactions.reject', $tx) }}" class="ms-2">
      @csrf
      <input type="hidden" name="reject_reason" value="Rejected by supervisor">
      <button class="btn btn-outline-danger">Reject</button>
    </form>
  @endcan

  @can('approveAsDirector', $tx)
    <form method="POST" action="{{ route('fuel-transactions.approveDirector', $tx) }}">
      @csrf
      <button class="btn btn-primary">Approve (Director)</button>
    </form>
    <form method="POST" action="{{ route('fuel-transactions.reject', $tx) }}" class="ms-2">
      @csrf
      <input type="hidden" name="reject_reason" value="Rejected by director">
      <button class="btn btn-outline-danger">Reject</button>
    </form>
  @endcan

  @can('markPaid', $tx)
    <form method="POST" action="{{ route('fuel-transactions.markPaid', $tx) }}">
      @csrf
      <input type="hidden" name="payment_note" value="Paid via {{ strtoupper($tx->payment_method) }}">
      <button class="btn btn-warning">Mark Paid</button>
    </form>
  @endcan
</div>
@endsection
