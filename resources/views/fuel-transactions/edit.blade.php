@extends('layouts.app')

@section('content')
@include('partials._flash')

<h1 class="h4 mb-3">Edit Fuel Transaction</h1>

<form method="POST" action="{{ route('fuel-transactions.update', $tx) }}">
  @method('PUT')
  @include('fuel-transactions._form', ['tx' => $tx])
</form>

{{-- If creator can submit from edit page --}}
@can('submit', $tx)
  <form method="POST" action="{{ route('fuel-transactions.submit', $tx) }}" class="mt-3">
    @csrf
    <button class="btn btn-success">Submit for Approval</button>
  </form>
@endcan
@endsection
