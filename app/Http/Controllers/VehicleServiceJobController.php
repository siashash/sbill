<?php

namespace App\Http\Controllers;

use App\Models\VehicleServiceJob;
use App\Support\RolePermissionAccess;
use Illuminate\Http\Request;

class VehicleServiceJobController extends Controller
{
    private const MODULE_NAMES = ['vehicle_service_jobs', 'masters'];

    public function index()
    {
        $access = app(RolePermissionAccess::class);
        $canView = $this->can($access, 'view');
        $canAdd = $this->can($access, 'add');
        $canEdit = $this->can($access, 'edit');
        $canDelete = $this->can($access, 'delete');

        abort_unless($canView || $canAdd || $canEdit || $canDelete, 403);

        $vehicleServiceJobs = VehicleServiceJob::orderBy('id', 'desc')->get();

        return view('vehicle_service_jobs.index', compact('vehicleServiceJobs', 'canAdd', 'canEdit', 'canDelete'));
    }

    public function store(Request $request)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'add'), 403);

        $validated = $request->validate([
            'job_name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        VehicleServiceJob::create($validated);

        return redirect()->route('vehicle_service_jobs.index')
            ->with('success', 'Vehicle service job created successfully.');
    }

    public function edit(VehicleServiceJob $vehicle_service_job)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'edit'), 403);

        return view('vehicle_service_jobs.edit', compact('vehicle_service_job'));
    }

    public function update(Request $request, VehicleServiceJob $vehicle_service_job)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'edit'), 403);

        $validated = $request->validate([
            'job_name' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        $vehicle_service_job->update($validated);

        return redirect()->route('vehicle_service_jobs.index')
            ->with('success', 'Vehicle service job updated successfully.');
    }

    public function destroy(VehicleServiceJob $vehicle_service_job)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'delete'), 403);

        $vehicle_service_job->delete();

        return redirect()->route('vehicle_service_jobs.index')
            ->with('success', 'Vehicle service job deleted successfully.');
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
