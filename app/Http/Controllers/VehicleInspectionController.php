<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\VehicleInspection;
use App\Models\VehicleJobcard;
use App\Models\VehicleServiceJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class VehicleInspectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inspections = VehicleInspection::with(['jobcard', 'services', 'spares'])->orderBy('id', 'desc')->get();
        return view('vehicle_inspections.index', compact('inspections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jobcards = VehicleJobcard::orderBy('id', 'desc')->get();
        $serviceJobs = VehicleServiceJob::where('is_active', 1)->orderBy('job_name')->get();
        $products = Product::where('status', 1)->orderBy('product_name')->get();
        return view('vehicle_inspections.create', compact('jobcards', 'serviceJobs', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateInspectionPayload($request);

        DB::beginTransaction();
        try {
            $inspection = VehicleInspection::create([
                'jobcard_id' => $validated['jobcard_id'],
                'inspection_notes' => $validated['inspection_notes'] ?? null,
                'estimate_cost' => $validated['estimate_cost'] ?? 0,
                'customer_approved' => $request->boolean('customer_approved'),
            ]);

            $this->persistInspectionDetails($inspection, $validated['services'], $validated['spares']);

            DB::commit();
            return redirect()->route('vehicle-inspections.index')->with('success', 'Inspection created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error creating inspection: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $vehicle_inspection = VehicleInspection::with(['jobcard', 'services', 'spares'])->findOrFail($id);
        return view('vehicle_inspections.show', compact('vehicle_inspection'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $vehicle_inspection = VehicleInspection::with(['services', 'spares'])->findOrFail($id);
        $jobcards = VehicleJobcard::orderBy('id', 'desc')->get();
        $serviceJobs = VehicleServiceJob::where('is_active', 1)->orderBy('job_name')->get();
        $products = Product::where('status', 1)->orderBy('product_name')->get();
        return view('vehicle_inspections.edit', compact('vehicle_inspection', 'jobcards', 'serviceJobs', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $vehicle_inspection = VehicleInspection::findOrFail($id);
        $validated = $this->validateInspectionPayload($request, $vehicle_inspection);

        DB::beginTransaction();
        try {
            $vehicle_inspection->update([
                'jobcard_id' => $validated['jobcard_id'],
                'inspection_notes' => $validated['inspection_notes'] ?? null,
                'estimate_cost' => $validated['estimate_cost'] ?? 0,
                'customer_approved' => $request->boolean('customer_approved'),
            ]);

            $vehicle_inspection->services()->delete();
            $vehicle_inspection->spares()->delete();

            $this->persistInspectionDetails($vehicle_inspection, $validated['services'], $validated['spares']);

            DB::commit();
            return redirect()->route('vehicle-inspections.index')->with('success', 'Inspection updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error updating inspection: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VehicleInspection $vehicle_inspection)
    {
        $vehicle_inspection->delete();
        return redirect()->route('vehicle-inspections.index')->with('success', 'Inspection deleted successfully.');
    }

    public function getJobcardDetails($id)
    {
        $jobcard = VehicleJobcard::find($id);
        if (! $jobcard) {
            return response()->json(['error' => 'Jobcard not found'], 404);
        }

        return response()->json([
            'jcno' => $jobcard->jcno,
            'date' => $jobcard->date ? $jobcard->date->format('Y-m-d') : '',
            'veh_regno' => $jobcard->veh_regno,
            'odo_reading' => $jobcard->odo_reading,
            'advisor_name' => $jobcard->advisor_name,
            'remarks' => $jobcard->remarks,
        ]);
    }

    private function validateInspectionPayload(Request $request, ?VehicleInspection $vehicleInspection = null): array
    {
        $payload = $request->all();
        $payload['services'] = $this->sanitizeServices($request->input('services', []));
        $payload['spares'] = $this->sanitizeSpares($request->input('spares', []));

        $validator = Validator::make($payload, [
            'jobcard_id' => ['required', 'exists:vehicle_jobcards,id'],
            'inspection_notes' => ['nullable', 'string'],
            'estimate_cost' => ['nullable', 'numeric', 'min:0'],
            'customer_approved' => ['nullable', 'boolean'],
            'services' => ['nullable', 'array'],
            'services.*.service_job_id' => ['nullable', 'exists:vehicle_service_jobs,id'],
            'services.*.service_name' => ['nullable', 'string'],
            'services.*.amount' => ['required', 'numeric', 'min:0'],
            'spares' => ['nullable', 'array'],
            'spares.*.product_id' => ['nullable', 'exists:products,id'],
            'spares.*.spare_name' => ['nullable', 'string'],
            'spares.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'spares.*.unit_price' => ['required', 'numeric', 'min:0'],
            'spares.*.total_price' => ['required', 'numeric', 'min:0'],
        ]);

        $validator->after(function ($validator) use ($payload, $vehicleInspection) {
            if (empty($payload['services']) && empty($payload['spares'])) {
                $validator->errors()->add('services', 'Either one service job or one spare item is required to save the estimate.');
            }

            foreach ($payload['services'] as $index => $service) {
                if (empty($service['service_job_id']) && $service['service_name'] === '') {
                    $validator->errors()->add("services.$index.service_name", 'The service name field is required when no service job is selected.');
                }
            }

            foreach ($payload['spares'] as $index => $spare) {
                if (empty($spare['product_id']) && $spare['spare_name'] === '') {
                    $validator->errors()->add("spares.$index.spare_name", 'The spare name field is required when no spare item is selected.');
                }
            }

            $jobcard = VehicleJobcard::find($payload['jobcard_id'] ?? null);
            if (! $jobcard) {
                return;
            }

            $duplicateEstimate = VehicleInspection::where('id', '!=', $vehicleInspection?->id ?? 0)
                ->whereHas('jobcard', function ($query) use ($jobcard) {
                    $query->where('veh_regno', $jobcard->veh_regno)
                        ->whereDate('date', $jobcard->date);
                })
                ->exists();

            if ($duplicateEstimate) {
                $validator->errors()->add('jobcard_id', 'Estimate already created for this vehicle number on the same day.');
            }
        });

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();
        $validated['services'] = $payload['services'];
        $validated['spares'] = $payload['spares'];

        return $validated;
    }

    private function sanitizeServices(array $services): array
    {
        return collect($services)
            ->map(function ($service) {
                return [
                    'service_job_id' => $service['service_job_id'] ?? null,
                    'service_name' => trim((string) ($service['service_name'] ?? '')),
                    'amount' => $service['amount'] ?? null,
                ];
            })
            ->filter(function ($service) {
                return ! empty($service['service_job_id']) || $service['service_name'] !== '';
            })
            ->values()
            ->all();
    }

    private function sanitizeSpares(array $spares): array
    {
        return collect($spares)
            ->map(function ($spare) {
                return [
                    'product_id' => $spare['product_id'] ?? null,
                    'spare_name' => trim((string) ($spare['spare_name'] ?? '')),
                    'quantity' => $spare['quantity'] ?? null,
                    'unit_price' => $spare['unit_price'] ?? null,
                    'total_price' => $spare['total_price'] ?? null,
                ];
            })
            ->filter(function ($spare) {
                return ! empty($spare['product_id']) || $spare['spare_name'] !== '';
            })
            ->values()
            ->all();
    }

    private function persistInspectionDetails(VehicleInspection $inspection, array $services, array $spares): void
    {
        foreach ($services as $service) {
            if (! empty($service['service_job_id']) && empty($service['service_name'])) {
                $serviceJob = VehicleServiceJob::find($service['service_job_id']);
                $service['service_name'] = $serviceJob?->job_name;
            }

            $inspection->services()->create($service);
        }

        foreach ($spares as $spare) {
            if (! empty($spare['product_id']) && empty($spare['spare_name'])) {
                $product = Product::find($spare['product_id']);
                $spare['spare_name'] = $product?->product_name;
            }

            $inspection->spares()->create($spare);
        }
    }
}
