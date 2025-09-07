@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Add Vehicle</h1>
    @include('layouts.flash')

    <form method="POST" action="{{ route('vehicles.store') }}">
        @include('vehicles._form', ['submitLabel' => 'Create'])
    </form>
</div>
@endsection
