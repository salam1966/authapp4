@extends('layouts.app')

@section('content')
@include('partials._flash')

<h1 class="h4 mb-3">New Fuel Transaction</h1>

<form method="POST" action="{{ route('fuel-transactions.store') }}">
  @include('fuel-transactions._form', ['tx' => null])
</form>
@endsection
