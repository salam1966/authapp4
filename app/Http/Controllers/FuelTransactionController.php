<?php

namespace App\Http\Controllers;

use App\Models\FuelTransaction;
use App\Models\Vehicle;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class FuelTransactionController extends Controller
{
    use AuthorizesRequests;
    /**
     * List view, role-aware:
     * - user: only own submissions
     * - supervisor/director/accounts/admin: everything (you can filter by status via ?status=)
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $q = FuelTransaction::query()
            ->with(['vehicle', 'initiator', 'submittedBy', 'supervisor', 'director', 'paidBy'])
            ->when($user->role === 'user', function ($qq) use ($user) {
                $qq->where('submitted_by', $user->id);
            });

        if ($status = $request->query('status')) {
            $q->where('status', $status);
        }

        $tx = $q->latest('tx_date')->paginate(20);

        return view('fuel-transactions.index', compact('tx'));
    }

    public function show(FuelTransaction $fuelTransaction)
    {
        $this->authorize('view', $fuelTransaction);
        return view('fuel-transactions.show', ['tx' => $fuelTransaction->load(['vehicle', 'initiator'])]);
    }

    public function create()
    {
        $this->authorize('create', FuelTransaction::class);
        $user = Auth::user(); 
        $currentEmployee = $user->employee; 

        if (! $currentEmployee) {
        abort(403, 'No employee profile linked to your account.');
        }

        return view('fuel-transactions.create', [
            'vehicles'  => Vehicle::orderBy('registration_no')->get(['id','registration_no','model']),
            'employees' => Employee::orderBy('name')->get(['id','name','eid']),
            'currentEmployee' => $currentEmployee,
            
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', FuelTransaction::class);

        $data = $this->validated($request);
        $this->assertOdometerIsMonotonic($data['vehicle_id'], $data['odometer']);
        $this->assertAmountMatches($data['litres'], $data['rate_per_litre'], $data['amount']);

        DB::transaction(function () use ($data, $request) {
            $data['status']       = $data['status'] ?? 'draft';
            $data['submitted_by'] = $request->user()->id; // creator/owner for policy checks (even in draft)
            FuelTransaction::create($data);
        });

        return redirect()->route('fuel-transactions.index')->with('success', 'Fuel transaction created.');
    }

    public function edit(FuelTransaction $fuelTransaction)
    {
        $this->authorize('update', $fuelTransaction);
        $user = Auth::user(); 
        $currentEmployee = $user->employee; 

        if (! $currentEmployee) {
        abort(403, 'No employee profile linked to your account.');
        }

        return view('fuel-transactions.edit', [
            'tx'        => $fuelTransaction,
            'vehicles'  => Vehicle::orderBy('registration_no')->get(['id','registration_no','model']),
            'employees' => Employee::orderBy('name')->get(['id','name','eid']),
            'currentEmployee'  => $currentEmployee,

        ]);
    }

    public function update(Request $request, FuelTransaction $fuelTransaction)
    {
        $this->authorize('update', $fuelTransaction);

        $data = $this->validated($request);
        $this->assertOdometerIsMonotonic($data['vehicle_id'], $data['odometer'], $fuelTransaction->id);
        $this->assertAmountMatches($data['litres'], $data['rate_per_litre'], $data['amount']);

        $fuelTransaction->update($data);

        return redirect()->route('fuel-transactions.show', $fuelTransaction)->with('ok', 'Fuel transaction updated.');
    }

    public function destroy(FuelTransaction $fuelTransaction)
    {
        $this->authorize('delete', $fuelTransaction);
        $fuelTransaction->delete();
        return redirect()->route('fuel-transactions.index')->with('ok', 'Fuel transaction deleted.');
    }

    /** -------------------------
     *  Workflow transitions
     *  ------------------------*/

    // user: draft -> submitted
    public function submit(FuelTransaction $fuelTransaction)
    {
        $this->authorize('submit', $fuelTransaction);

        $fuelTransaction->update([
            'status'       => 'submitted',
            'submitted_by' => auth()->id(),
            'submitted_at' => now(),
        ]);

        return back()->with('ok', 'Submitted for approval.');
    }

    // supervisor: submitted -> approved_supervisor
    public function approveSupervisor(FuelTransaction $fuelTransaction)
    {
        $this->authorize('approveAsSupervisor', $fuelTransaction);

        $fuelTransaction->update([
            'status'        => 'approved_supervisor',
            'supervisor_id' => auth()->id(),
            'supervisor_at' => now(),
        ]);

        return back()->with('ok', 'Approved by supervisor.');
    }

    // director: approved_supervisor -> approved_director
    public function approveDirector(FuelTransaction $fuelTransaction)
    {
        $this->authorize('approveAsDirector', $fuelTransaction);

        $fuelTransaction->update([
            'status'      => 'approved_director',
            'director_id' => auth()->id(),
            'director_at' => now(),
        ]);

        return back()->with('ok', 'Approved by director.');
    }

    // supervisor/director can reject during their steps
    public function reject(Request $request, FuelTransaction $fuelTransaction)
    {
        $this->authorize('reject', $fuelTransaction);

        $request->validate(['reject_reason' => 'required|string|max:1000']);

        $fuelTransaction->update([
            'status'         => 'rejected',
            'reject_reason'  => $request->input('reject_reason'),
            // (optional) clear approval stamps if you want it fully editable again:
            // 'supervisor_id' => null, 'supervisor_at' => null,
            // 'director_id'   => null, 'director_at'   => null,
        ]);

        return back()->with('ok', 'Request rejected.');
    }

    // accounts: approved_director -> paid
    public function markPaid(Request $request, FuelTransaction $fuelTransaction)
    {
        $this->authorize('markPaid', $fuelTransaction);

        $request->validate(['payment_note' => 'nullable|string|max:255']);

        $fuelTransaction->update([
            'status'       => 'paid',
            'paid_by'      => auth()->id(),
            'paid_at'      => now(),
            'payment_note' => $request->input('payment_note'),
        ]);

        return back()->with('ok', 'Marked as paid.');
    }

    /** -------------------------
     *  Helpers & Validation
     *  ------------------------*/

    private function validated(Request $request): array
    {
        return $request->validate([
            'tx_date'        => ['required','date'],
            'vehicle_id'     => ['required','exists:vehicles,id'],
            'initiator_id'   => ['required','exists:employees,id'],
            'fuel_type'      => ['required','in:CNG,Octane,LPG,Hybrid'],
            'odometer'       => ['required','integer','min:0'],

            'litres'         => ['required','numeric','min:0.001'],
            'rate_per_litre' => ['required','numeric','min:0.01'],
            'amount'         => ['required','numeric','min:0'],

            'payment_method' => ['required','in:bkash,cash,gss_slip,card'],
            'payment_ref'    => ['nullable','string','max:120'],
            'payer_phone'    => ['nullable','string','max:20'],
            'attachment_path'=> ['nullable','string','max:255'],

            // status is set by workflow; optional in create/update if you allow drafts
            'status'         => ['sometimes','in:draft,submitted,approved_supervisor,approved_director,rejected,paid'],
        ]);
    }

    private function assertAmountMatches(float $litres, float $rate, float $amount): void
    {
        if (abs(($litres * $rate) - $amount) > 0.01) {
            abort(422, 'Amount must equal litres × rate (±0.01).');
        }
    }

    /**
     * Ensure odometer never decreases for a given vehicle.
     *
     * @param int $vehicleId
     * @param int $newOdo
     * @param int|null $ignoreTxId when updating an existing row
     */
    private function assertOdometerIsMonotonic(int $vehicleId, int $newOdo, int $ignoreTxId = null): void
    {
        $last = FuelTransaction::where('vehicle_id', $vehicleId)
            ->when($ignoreTxId, fn($q) => $q->where('id', '!=', $ignoreTxId))
            ->orderByDesc('tx_date')
            ->orderByDesc('id')
            ->value('odometer');

        if (!is_null($last) && $newOdo < $last) {
            abort(422, "Odometer must not decrease (last recorded: {$last}).");
        }
    }
}
