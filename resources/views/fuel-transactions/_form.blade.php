@php
    // When editing, use existing tx values; when creating, default to now() and current employee
    $isEdit = isset($tx) && $tx !== null;

    // Prefer $tx->initiator if relation available; otherwise fall back to $currentEmployee
    $initiator = $isEdit && isset($tx->initiator) ? $tx->initiator : ($currentEmployee ?? null);

    // Safe values
    $txDateValue = old('tx_date',
        $isEdit
            ? optional($tx->tx_date)->format('Y-m-d')
            : now()->format('Y-m-d')
    );

    $initiatorName  = old('initiator_name', $initiator->name ?? '');
    $initiatorId    = old('initiator_id', $initiator->id ?? '');
    $initiatorPhone = old('payer_phone', $initiator->mobile ?? ''); // assuming column is `mobile`
@endphp

@csrf

<div class="row g-3">
  {{-- Date (read-only, prefilled to today or existing) --}}
  <div class="col-md-3">
    <label class="form-label">Date</label>
    <input type="date"
           name="tx_date"
           class="form-control"
           value="{{ $txDateValue }}"
           readonly
           required>
    @error('tx_date') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  {{-- Vehicle --}}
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
    @error('vehicle_id') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  {{-- Initiator (read-only name + hidden id) --}}
  <div class="col-md-5">
    <label class="form-label">Initiator</label>
    <input type="text"
           class="form-control"
           value="{{ $initiatorName }}"
           readonly>
    <input type="hidden" name="initiator_id" value="{{ $currentEmployee->id }}">
    {{-- Hidden field to submit initiator_id --}}
    {{-- If you want a dropdown to select other employees, replace above with a <select> --}}
    {{-- and loop through $employees similar to vehicles --}}
    {{-- But typically, initiator is the logged-in user --}}
    @error('initiator_id') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  {{-- Fuel Type --}}
  <div class="col-md-3">
    <label class="form-label">Fuel Type</label>
    <select name="fuel_type" class="form-select" required>
      @foreach (['CNG','Octane','LPG','Hybrid'] as $ft)
        <option value="{{ $ft }}" @selected(old('fuel_type', $tx->fuel_type ?? null)===$ft)>{{ $ft }}</option>
      @endforeach
    </select>
    @error('fuel_type') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  {{-- Odometer --}}
  <div class="col-md-3">
    <label class="form-label">Odometer (km)</label>
    <input type="number" name="odometer" class="form-control" min="0"
           value="{{ old('odometer', $tx->odometer ?? null) }}" required>
    @error('odometer') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  {{-- Litres --}}
  <div class="col-md-2">
  <label class="form-label">Litres</label>
  <input type="number" step="0.001" min="0.001" name="litres" id="litres"
         class="form-control" value="{{ old('litres', $tx->litres ?? null) }}" required>
  @error('litres') <div class="text-danger small">{{ $message }}</div> @enderror
</div>

<div class="col-md-2">
  <label class="form-label">Rate / L</label>
  <input type="number" step="0.01" min="0.01" name="rate_per_litre" id="rate_per_litre"
         class="form-control" value="{{ old('rate_per_litre', $tx->rate_per_litre ?? null) }}" required>
  @error('rate_per_litre') <div class="text-danger small">{{ $message }}</div> @enderror
</div>


  {{-- Amount (read-only, auto-calculated) --}}
  <div class="col-md-2">
  <label class="form-label">Amount</label>
  <input type="number" step="0.01" min="0" name="amount" id="amount"
         class="form-control" value="{{ old('amount', $tx->amount ?? 0.00) }}" readonly required>
  @error('amount') <div class="text-danger small">{{ $message }}</div> @enderror
</div>


  {{-- Payment Method --}}
  <div class="col-md-2">
    <label class="form-label">Payment Method</label>
    <select name="payment_method" class="form-select" required>
      @foreach (['bkash','cash','gss_slip','card'] as $pm)
        <option value="{{ $pm }}" @selected(old('payment_method', $tx->payment_method ?? null)===$pm)>{{ strtoupper($pm) }}</option>
      @endforeach
    </select>
    @error('payment_method') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  {{-- Payment Ref --}}
  <div class="col-md-4">
    <label class="form-label">Payment Ref (bKash trx / slip)</label>
    <input type="text" name="payment_ref" class="form-control"
           value="{{ old('payment_ref', $tx->payment_ref ?? null) }}">
    @error('payment_ref') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  {{-- Payer Phone (read-only, from employee.mobile) --}}
  <div class="col-md-4">
    <label class="form-label">Payer Phone</label>
    <input type="text" name="payer_phone" class="form-control"
           value="{{ $currentEmployee->mobile }}" readonly>
    @error('payer_phone') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  {{-- Attachment Path (optional) --}}
  <div class="col-md-4">
    <label class="form-label">Attachment Path (optional)</label>
    <input type="text" name="attachment_path" class="form-control"
           value="{{ old('attachment_path', $tx->attachment_path ?? null) }}">
    {{-- switch to <input type="file"> later when you add Storage --}}
    @error('attachment_path') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="col-12">
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('fuel-transactions.index') }}" class="btn btn-outline-secondary">Cancel</a>
  </div>
</div>

@push('scripts')
<script>
(function () {
  var litres = document.getElementById('litres');
  var rate   = document.getElementById('rate_per_litre');
  var amount = document.getElementById('amount');

  if (!litres || !rate || !amount) return;

  function recalc() {
    var L = parseFloat(litres.value.replace(',', '.')) || 0;
    var R = parseFloat(rate.value.replace(',', '.'))   || 0;
    amount.value = (L * R).toFixed(2);
  }

  litres.addEventListener('input', recalc);
  rate.addEventListener('input', recalc);

  // Prefill on load (useful in edit form or when old() is present)
  recalc();
})();
</script>
@endpush
