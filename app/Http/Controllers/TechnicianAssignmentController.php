<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use App\Models\TechnicianAssignment;
use App\Models\VehicleJobcard;
use App\Support\RolePermissionAccess;
use Illuminate\Http\Request;

class TechnicianAssignmentController extends Controller
{
    private const MODULE_NAMES = ['technician_assignments', 'jobcards'];

    public function index()
    {
        $access = app(RolePermissionAccess::class);
        $canView = $this->can($access, 'view');
        $canAdd = $this->can($access, 'add');
        $canEdit = $this->can($access, 'edit');
        $canDelete = $this->can($access, 'delete');

        abort_unless($canView || $canAdd || $canEdit || $canDelete, 403);

        $assignments = TechnicianAssignment::with(['jobcard', 'technician'])
            ->orderBy('id', 'desc')
            ->get();

        return view('technician_assignments.index', compact('assignments', 'canAdd', 'canEdit', 'canDelete'));
    }

    public function create()
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'add'), 403);

        $jobcards = VehicleJobcard::orderBy('id', 'desc')->get();
        $technicians = Technician::where('is_active', true)->orderBy('Name')->get();

        return view('technician_assignments.create', compact('jobcards', 'technicians'));
    }

    public function store(Request $request)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'add'), 403);

        $validated = $request->validate([
            'jobcard_id' => ['required', 'exists:vehicle_jobcards,id'],
            'technician_id' => ['required', 'exists:technicians,id'],
            'assigned_date' => ['required', 'date'],
            'status' => ['required', 'string', 'in:Pending,In Progress,Completed'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        TechnicianAssignment::create($validated);

        return redirect()->route('technician-assignments.index')
            ->with('success', 'Technician assigned successfully.');
    }

    public function edit(TechnicianAssignment $technician_assignment)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'edit'), 403);

        $jobcards = VehicleJobcard::orderBy('id', 'desc')->get();
        $technicians = Technician::where('is_active', true)->orderBy('Name')->get();

        return view('technician_assignments.edit', compact('technician_assignment', 'jobcards', 'technicians'));
    }

    public function update(Request $request, TechnicianAssignment $technician_assignment)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'edit'), 403);

        $validated = $request->validate([
            'jobcard_id' => ['required', 'exists:vehicle_jobcards,id'],
            'technician_id' => ['required', 'exists:technicians,id'],
            'assigned_date' => ['required', 'date'],
            'status' => ['required', 'string', 'in:Pending,In Progress,Completed'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $technician_assignment->update($validated);

        return redirect()->route('technician-assignments.index')
            ->with('success', 'Assignment updated successfully.');
    }

    public function destroy(TechnicianAssignment $technician_assignment)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'delete'), 403);

        $technician_assignment->delete();

        return redirect()->route('technician-assignments.index')
            ->with('success', 'Assignment deleted successfully.');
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
