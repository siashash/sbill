<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use App\Models\Vehicle;
use App\Models\VehicleJobcard;
use App\Models\VehicleServiceJob;
use App\Support\RolePermissionAccess;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehicleJobcardController extends Controller
{
    private const MODULE_NAMES = ['vehicle_jobcards', 'jobcards'];

    public function index()
    {
        $access = app(RolePermissionAccess::class);
        $canView = $this->can($access, 'view');
        $canAdd = $this->can($access, 'add');
        $canEdit = $this->can($access, 'edit');
        $canDelete = $this->can($access, 'delete');

        abort_unless($canView || $canAdd || $canEdit || $canDelete, 403);

        $vehicleJobcards = VehicleJobcard::orderBy('id', 'desc')->get();
        $serviceJobs = VehicleServiceJob::orderBy('job_name')->get();
        $jobMap = $serviceJobs->pluck('job_name', 'id')->toArray();
        $advisors = Technician::where('is_active', true)->orderBy('Name')->get();

        return view('vehicle_jobcards.index', compact(
            'vehicleJobcards',
            'serviceJobs',
            'jobMap',
            'advisors',
            'canAdd',
            'canEdit',
            'canDelete'
        ));
    }

    public function store(Request $request)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'add'), 403);

        $validated = $this->validatePayload($request);
        $validated['jcno'] = $this->nextJobcardNumber();
        $validated['vehicle_body_report'] = $this->decodeBodyReport($request->input('vehicle_body_report'));

        VehicleJobcard::create($validated);

        return redirect()->route('vehicle_jobcards.index')
            ->with('success', 'Vehicle jobcard created successfully.');
    }

    public function edit(VehicleJobcard $vehicle_jobcard)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'edit'), 403);
        if ($response = $this->ensureSameDayModification($vehicle_jobcard, 'edit')) {
            return $response;
        }

        $serviceJobs = VehicleServiceJob::orderBy('job_name')->get();
        $advisors = Technician::where('is_active', true)->orderBy('Name')->get();
        $jobMap = $serviceJobs->pluck('job_name', 'id')->toArray();

        return view('vehicle_jobcards.edit', compact('vehicle_jobcard', 'serviceJobs', 'advisors', 'jobMap'));
    }

    public function update(Request $request, VehicleJobcard $vehicle_jobcard)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'edit'), 403);
        if ($response = $this->ensureSameDayModification($vehicle_jobcard, 'update')) {
            return $response;
        }

        $isClosing = $request->boolean('close_jobcard');

        if ($isClosing && ! $request->filled('time_in')) {
            $request->merge(['time_in' => $vehicle_jobcard->time_in]);
        }

        $validated = $this->validatePayload($request, $vehicle_jobcard, $isClosing);
        $validated['vehicle_body_report'] = $this->decodeBodyReport($request->input('vehicle_body_report'));

        if ($isClosing && empty($vehicle_jobcard->time_out)) {
            $validated['time_out'] = Carbon::now()->format('H:i');
        }

        $vehicle_jobcard->update($validated);

        return redirect()->route('vehicle_jobcards.index')
            ->with('success', 'Vehicle jobcard updated successfully.');
    }

    public function destroy(VehicleJobcard $vehicle_jobcard)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'delete'), 403);
        if ($response = $this->ensureSameDayModification($vehicle_jobcard, 'delete')) {
            return $response;
        }

        $vehicle_jobcard->delete();

        return redirect()->route('vehicle_jobcards.index')
            ->with('success', 'Vehicle jobcard deleted successfully.');
    }

    public function vehicleByRegNo(Request $request)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'view'), 403);

        $regNo = strtoupper(trim((string) $request->query('regno', '')));

        if ($regNo === '') {
            return response()->json(['data' => null]);
        }

        $vehicle = Vehicle::where('vr_no', $regNo)->first();

        if (! $vehicle) {
            return response()->json(['data' => null]);
        }

        return response()->json([
            'data' => [
                'vr_no' => $vehicle->vr_no,
                'ch_no' => $vehicle->ch_no,
                'brand' => $vehicle->brand,
                'model' => $vehicle->model,
                'type' => $vehicle->type,
                'mfg_year' => $vehicle->mfg_year,
                'customer_name' => $vehicle->customer_name,
                'mobile_number' => $vehicle->mobile_number,
                'place' => $vehicle->place,
            ],
        ]);
    }

    private function validatePayload(Request $request, ?VehicleJobcard $vehicleJobcard = null, bool $isClosing = false): array
    {
        $normalizedRegNo = strtoupper(trim((string) $request->input('veh_regno')));

        return $request->validate([
            'date' => ['required', 'date'],
            'veh_regno' => [
                'required',
                'string',
                'max:100',
                Rule::unique('vehicle_jobcards', 'veh_regno')
                    ->ignore($vehicleJobcard?->id)
                    ->where(function ($query) use ($request, $normalizedRegNo) {
                        return $query->where('veh_regno', $normalizedRegNo)
                            ->whereDate('date', $request->input('date'));
                    }),
            ],
            'odo_reading' => ['nullable', 'string', 'max:50'],
            'time_in' => [$isClosing ? 'nullable' : 'required', 'date_format:H:i'],
            'time_out' => ['nullable', 'date_format:H:i'],
            'jobs' => ['nullable', 'array'],
            'jobs.*' => ['integer', Rule::exists('vehicle_service_jobs', 'id')],
            'advisor_name' => ['nullable', 'string', 'max:150'],
            'vehicle_body_report' => ['nullable', 'string'],
            'remarks' => ['nullable', 'string', 'max:1000'],
            'inspection_checklist' => ['nullable', 'array'],
            'inspection_checklist.*' => ['nullable', 'string'],
        ], [
            'veh_regno.unique' => 'A jobcard already exists for this vehicle registration number on the selected date.',
        ]);
    }

    private function decodeBodyReport(?string $value): array
    {
        if ($value === null || trim($value) === '') {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function nextJobcardNumber(): string
    {
        $last = VehicleJobcard::orderBy('id', 'desc')->value('jcno');
        $next = 1;

        if ($last) {
            $numeric = (int) preg_replace('/\D+/', '', $last);
            $next = max(1, $numeric + 1);
        }

        return 'JC-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    private function ensureSameDayModification(VehicleJobcard $vehicleJobcard, string $action): ?RedirectResponse
    {
        if ($vehicleJobcard->date && $vehicleJobcard->date->isToday()) {
            return null;
        }

        $actionLabel = match ($action) {
            'edit' => 'edited',
            'update' => 'updated',
            'delete' => 'deleted',
            default => 'modified',
        };

        return redirect()->route('vehicle_jobcards.index')
            ->with('error', 'Only today\'s jobcards can be ' . $actionLabel . '.');
    }

    private function can(RolePermissionAccess $access, string $action): bool
    {
        foreach (self::MODULE_NAMES as $moduleName) {
            if ($access->allows($moduleName)) {
                return true;
            }
        }

        return false;
    }
}
