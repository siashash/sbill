<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use App\Support\RolePermissionAccess;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TechnicianController extends Controller
{
    private const MODULE_NAMES = ['technicians', 'masters'];

    public function index()
    {
        $access = app(RolePermissionAccess::class);
        $canView = $this->can($access, 'view');
        $canAdd = $this->can($access, 'add');
        $canEdit = $this->can($access, 'edit');
        $canDelete = $this->can($access, 'delete');

        abort_unless($canView || $canAdd || $canEdit || $canDelete, 403);

        $technicians = Technician::orderBy('id', 'desc')->get();
        $profiles = Technician::whereNotNull('Tech_Profile')
            ->distinct()
            ->pluck('Tech_Profile')
            ->toArray();

        return view('technicians.index', compact('technicians', 'profiles', 'canAdd', 'canEdit', 'canDelete'));
    }

    public function store(Request $request)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'add'), 403);

        $validated = $request->validate([
            'Name' => ['required', 'string', 'max:255'],
            'Tech_Profile' => ['required', 'string', 'max:255', 'unique:technicians,Tech_Profile'],
            'is_active' => ['required', 'boolean'],
        ]);

        Technician::create($validated);

        return redirect()->route('technicians.index')
            ->with('success', 'Technician created successfully.');
    }

    public function edit(Technician $technician)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'edit'), 403);

        return view('technicians.edit', compact('technician'));
    }

    public function update(Request $request, Technician $technician)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'edit'), 403);

        $validated = $request->validate([
            'Name' => ['required', 'string', 'max:255'],
            'Tech_Profile' => [
                'required', 
                'string', 
                'max:255', 
                Rule::unique('technicians', 'Tech_Profile')->ignore($technician->id)
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        $technician->update($validated);

        return redirect()->route('technicians.index')
            ->with('success', 'Technician updated successfully.');
    }

    public function destroy(Technician $technician)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'delete'), 403);

        $technician->delete();

        return redirect()->route('technicians.index')
            ->with('success', 'Technician deleted successfully.');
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
