<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::query()
            ->when(request('vr_no'), function ($query, $vrNo) {
                $query->where('vr_no', 'like', '%' . strtoupper($vrNo) . '%');
            })
            ->when(request('mobile_number'), function ($query, $mobile) {
                $query->where('mobile_number', 'like', '%' . $mobile . '%');
            })
            ->orderByDesc('id')
            ->get();

        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('vehicles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vr_no' => ['required', 'string', 'max:255', 'unique:vehicles,vr_no'],
            'ch_no' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:petrol,diesel,ev,cng'],
            'mfg_year' => ['required', 'digits:4', 'integer', 'min:1900', 'max:' . (int) date('Y')],
            'customer_name' => ['required', 'string', 'max:255'],
            'mobile_number' => ['required', 'digits:10'],
            'place' => ['required', 'string', 'max:255'],
        ]);

        Vehicle::create($data);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle added successfully.');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'vr_no' => [
                'required',
                'string',
                'max:255',
                Rule::unique('vehicles', 'vr_no')->ignore($vehicle->id),
            ],
            'ch_no' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:petrol,diesel,ev,cng'],
            'mfg_year' => ['required', 'digits:4', 'integer', 'min:1900', 'max:' . (int) date('Y')],
            'customer_name' => ['required', 'string', 'max:255'],
            'mobile_number' => ['required', 'digits:10'],
            'place' => ['required', 'string', 'max:255'],
        ]);

        $vehicle->update($data);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return back()->with('success', 'Vehicle deleted successfully.');
    }
}
