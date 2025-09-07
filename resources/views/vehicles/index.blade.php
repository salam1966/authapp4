@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-3">Vehicles</h1>

    @include('layouts.flash')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="GET" class="d-flex" action="{{ route('vehicles.index') }}">
            <input name="q" value="{{ request('q') }}" class="form-control me-2" placeholder="Search reg/brand/model/area">
            <button class="btn btn-outline-secondary">Search</button>
        </form>
        <a href="{{ route('vehicles.create') }}" class="btn btn-primary">+ Add Vehicle</a>
    </div>

    <div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>Reg No</th>
                <th>Brand</th>
                <th>Model</th>
                <th>Year</th>
                <th>Fuel</th>
                <th>Area</th>
                <th>Unit Cost</th>
                <th>Inst Date</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($vehicles as $v)
            <tr>
                <td>{{ $v->registration_no }}</td>
                <td>{{ $v->brand }}</td>
                <td>{{ $v->model }}</td>
                <td>{{ $v->manufacture_year }}</td>
                <td>{{ $v->fuel_type }}</td>
                <td>{{ $v->area }}</td>
                <td>{{ $v->formatted_cost ?? number_format($v->unit_cost ?? 0, 2) }}</td>
                <td>{{ optional($v->inst_date)->format('Y-m-d') }}</td>
                <td class="text-end">
                    <a href="{{ route('vehicles.edit', $v) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    <form action="{{ route('vehicles.destroy', $v) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this vehicle?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="9">No vehicles found.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>

    {{ $vehicles->links() }}
</div>
@endsection
