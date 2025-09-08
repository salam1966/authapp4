@csrf

<div class="row g-3">
  <div class="col-md-3">
    <label class="form-label">Date</label>
    <input type="date" name="tx_date" class="form-control" value="{{ old('tx_date', optional($tx ?? null)->tx_date?->format('Y-m-d')) }}" required>
  </div>

  <div class="col-md-4">
    <label class="form-label">Vehicle</label>
    <select name="vehicle_id" class="form-select" required>
      <option value="">Select vehicle</option>
      @foreach ($vehicles as $v)
        <option value="{{ $v->id }}" @selected(old('vehicle_id', $tx->vehicle_id ?? null)==$v->id)>
          {{ $v->registration_no }} — {{ $v->model }}
        </option>
      @endforeach
    </select>
  </div>

  <div class="col-md-5">
    <label class="form-label">Initiator (Employee)</label>
    <select name="initiator_id" class="form-select" required>
      <option value="">Select employee</option>
      @foreach ($employees as $e)
        <option value="{{ $e->id }}" @selected(old('initiator_id', $tx->initiator_id ?? null)==$e->id)>
          {{ $e->name }} @if($e->eid) (EID: {{ $e->eid }}) @endif
        </option>
      @endforeach
    </select>
  </div>

  <div class="col-md-3">
    <label class="form-label">Fuel Type</label>
    <select name="fuel_type" class="form-select" required>
      @foreach (['CNG','Octane','LPG','Hybrid'] as $ft)
        <option value="{{ $ft }}" @selected(old('fuel_type', $tx->fuel_type ?? null)===$ft)>{{ $ft }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-3">
    <label class="form-label">Odometer (km)</label>
    <input type="number" name="odometer" class="form-control" min="0" value="{{ old('odometer', $tx->odometer ?? null) }}" required>
  </div>

  <div class="col-md-2">
    <label class="form-label">Litres</label>
    <input type="number" step="0.001" min="0.001" name="litres" class="form-control" value="{{ old('litres', $tx->litres ?? null) }}" required>
  </div>

  <div class="col-md-2">
    <label class="form-label">Rate / L</label>
    <input type="number" step="0.01" min="0.01" name="rate_per_litre" class="form-control" value="{{ old('rate_per_litre', $tx->rate_per_litre ?? null) }}" required>
  </div>

  <div class="col-md-2">
    <label class="form-label">Amount</label>
    <input type="number" step="0.01" min="0" name="amount" class="form-control" value="{{ old('amount', $tx->amount ?? null) }}" required>
  </div>

  <div class="col-md-2">
    <label class="form-label">Payment Method</label>
    <select name="payment_method" class="form-select" required>
      @foreach (['bkash','cash','gss_slip','card'] as $pm)
        <option value="{{ $pm }}" @selected(old('payment_method', $tx->payment_method ?? null)===$pm)>{{ strtoupper($pm) }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-4">
    <label class="form-label">Payment Ref (bKash trx / slip)</label>
    <input type="text" name="payment_ref" class="form-control" value="{{ old('payment_ref', $tx->payment_ref ?? null) }}">
  </div>

  <div class="col-md-4">
    <label class="form-label">Payer Phone</label>
    <input type="text" name="payer_phone" class="form-control" value="{{ old('payer_phone', $tx->payer_phone ?? null) }}">
  </div>

  <div class="col-md-4">
    <label class="form-label">Attachment Path (optional)</label>
    <input type="text" name="attachment_path" class="form-control" value="{{ old('attachment_path', $tx->attachment_path ?? null) }}">
    {{-- If you later add file uploads, change this to <input type="file"> and handle Storage --}}
  </div>

  <div class="col-12">
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('fuel-transactions.index') }}" class="btn btn-outline-secondary">Cancel</a>
  </div>
</div>
