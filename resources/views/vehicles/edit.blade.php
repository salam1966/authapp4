@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Edit Vehicle</h1>
    @include('layouts.flash')

    <form method="POST" action="{{ route('vehicles.update', $vehicle) }}">
        @method('PUT')
        @include('vehicles._form', ['submitLabel' => 'Update'])
    </form>
</div>
@endsection
