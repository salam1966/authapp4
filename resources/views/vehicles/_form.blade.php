{{-- resources/views/vehicles/_form.blade.php --}}
@csrf
<div class="row g-3">
  <div class="col-md-3">
    <label class="form-label">Area</label>
    <input type="text" name="area" class="form-control" value="{{ old('area', $vehicle->area ?? '') }}" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Registration No</label>
    <input type="text" name="registration_no" class="form-control" value="{{ old('registration_no', $vehicle->registration_no ?? '') }}" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Brand</label>
    <input type="text" name="brand" class="form-control" value="{{ old('brand', $vehicle->brand ?? '') }}" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Model</label>
    <input type="text" name="model" class="form-control" value="{{ old('model', $vehicle->model ?? '') }}" required>
  </div>

  <div class="col-md-3">
    <label class="form-label">Manufacture Year</label>
    <input type="number" name="manufacture_year" class="form-control" value="{{ old('manufacture_year', $vehicle->manufacture_year ?? '') }}" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Fuel Type</label>
    <select name="fuel_type" class="form-select" required>
      @foreach (['CNG','Octane','LPG','Hybrid'] as $opt)
        <option value="{{ $opt }}" @selected(old('fuel_type', $vehicle->fuel_type ?? '') === $opt)>{{ $opt }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">Location/POP</label>
    <input type="text" name="location_pop" class="form-control" value="{{ old('location_pop', $vehicle->location_pop ?? '') }}">
  </div>
  <div class="col-md-3">
    <label class="form-label">Purpose</label>
    <input type="text" name="purpose" class="form-control" value="{{ old('purpose', $vehicle->purpose ?? '') }}">
  </div>

  <div class="col-md-3">
    <label class="form-label">Engine No</label>
    <input type="text" name="engine_no" class="form-control" value="{{ old('engine_no', $vehicle->engine_no ?? '') }}">
  </div>
  <div class="col-md-3">
    <label class="form-label">Chassis No</label>
    <input type="text" name="chassis_no" class="form-control" value="{{ old('chassis_no', $vehicle->chassis_no ?? '') }}">
  </div>
  <div class="col-md-3">
    <label class="form-label">Mileage from Purchase</label>
    <input type="number" name="mileage_from_purchase" class="form-control" value="{{ old('mileage_from_purchase', $vehicle->mileage_from_purchase ?? '') }}">
  </div>

  <div class="col-md-3">
    <label class="form-label">Install Date</label>
    <input type="date" name="inst_date" class="form-control" value="{{ old('inst_date', optional($vehicle->inst_date ?? null)->format('Y-m-d')) }}">
  </div>
  <div class="col-md-3">
    <label class="form-label">As Of Date</label>
    <input type="date" name="as_of_date" class="form-control" value="{{ old('as_of_date', optional($vehicle->as_of_date ?? null)->format('Y-m-d')) }}">
  </div>
  <div class="col-md-3">
    <label class="form-label">YIS</label>
    <input type="number" name="yis" class="form-control" value="{{ old('yis', $vehicle->yis ?? '') }}">
  </div>
  <div class="col-md-3">
    <label class="form-label">Unit Cost (Taka)</label>
    <input type="number" step="0.01" name="unit_cost" class="form-control" value="{{ old('unit_cost', $vehicle->unit_cost ?? '') }}">
  </div>
  <div class="col-md-3">
    <label class="form-label">Car Age (Years)</label>
    <input type="number" name="car_age_years" class="form-control" value="{{ old('car_age_years', $vehicle->car_age_years ?? '') }}">
  </div>
</div>

<div class="mt-3 d-flex gap-2">
  <button class="btn btn-primary">{{ $submitLabel }}</button>
  <a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Cancel</a>
</div>
