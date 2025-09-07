<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $q = Vehicle::query();

        // Simple search (optional)
        if ($term = $request->get('q')) {
            $q->where(function ($w) use ($term) {
                $w->where('registration_no', 'like', "%{$term}%")
                  ->orWhere('brand', 'like', "%{$term}%")
                  ->orWhere('model', 'like', "%{$term}%")
                  ->orWhere('area', 'like', "%{$term}%");
            });
        }

        $vehicles = $q->orderBy('id', 'desc')->paginate(15)->withQueryString();
        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('vehicles.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Vehicle::create($data);
        return redirect()->route('vehicles.index')->with('success', 'Vehicle created.');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $this->validated($request, $vehicle->id);
        $vehicle->update($data);
        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted.');
    }

    private function validated(Request $request, $ignoreId = null): array
    {
        $uniqueReg = 'unique:vehicles,registration_no';
        if ($ignoreId) $uniqueReg .= ',' . $ignoreId;

        return $request->validate([
            'area' => ['required','string','max:100'],
            'registration_no' => ['required','string','max:50', $uniqueReg],
            'brand' => ['required','string','max:100'],
            'model' => ['required','string','max:100'],
            'manufacture_year' => ['required','integer','min:1950','max:'.(date('Y')+1)],
            'fuel_type' => ['required','in:CNG,Octane,LPG,Hybrid'],
            'location_pop' => ['nullable','string','max:120'],
            'purpose' => ['nullable','string','max:120'],
            'engine_no' => ['nullable','string','max:80','unique:vehicles,engine_no,' . ($ignoreId ?? 'NULL')],
            'chassis_no' => ['nullable','string','max:80','unique:vehicles,chassis_no,' . ($ignoreId ?? 'NULL')],
            'mileage_from_purchase' => ['nullable','integer','min:0'],
            'inst_date' => ['nullable','date'],
            'as_of_date' => ['nullable','date'],
            'yis' => ['nullable','integer','min:0','max:100'],
            'unit_cost' => ['nullable','numeric','min:0'],
            'car_age_years' => ['nullable','integer','min:0','max:100'],
        ]);
    }
}
