<?php

namespace App\Http\Controllers;

use App\Models\CompanyInformation;
use App\Support\RolePermissionAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CompanyInformationController extends Controller
{
    private const MODULE_NAMES = ['company-information', 'company-info', 'masters'];

    public function index()
    {
        $access = app(RolePermissionAccess::class);
        $canView = $this->can($access, 'view');
        $canAdd = $this->can($access, 'add');
        $canEdit = $this->can($access, 'edit');
        $canDelete = $this->can($access, 'delete');

        abort_unless($canView || $canAdd || $canEdit || $canDelete, 403);

        $companies = CompanyInformation::orderBy('id', 'desc')->get();

        return view('company_information.index', compact('companies', 'canAdd', 'canEdit', 'canDelete'));
    }

    public function store(Request $request)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'add'), 403);

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'sub_heading' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'telephone' => ['required', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'gst_no' => ['nullable', 'string', 'max:50'],
            'company_ac_upi_id' => ['nullable', 'string', 'max:100'],
            'bank_name' => ['nullable', 'string', 'max:120'],
            'bank_branch' => ['nullable', 'string', 'max:120'],
            'bank_account_no' => ['nullable', 'string', 'max:120'],
            'bank_ifsc' => ['nullable', 'string', 'max:50'],
            'logo' => ['nullable', 'image', 'max:1024'],
            'status' => ['required', 'in:0,1'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = (string) Str::uuid() . '.' . $file->getClientOriginalExtension();
            $targetDir = public_path('images/company-logos');
            if (! File::exists($targetDir)) {
                File::makeDirectory($targetDir, 0755, true);
            }
            $file->move($targetDir, $filename);
            $logoPath = 'images/company-logos/' . $filename;
        }

        CompanyInformation::create([
            'company_name' => $validated['company_name'],
            'sub_heading' => $validated['sub_heading'] ?? null,
            'address' => $validated['address'],
            'telephone' => $validated['telephone'],
            'website' => $validated['website'] ?? null,
            'email' => $validated['email'] ?? null,
            'gst_no' => $validated['gst_no'] ?? null,
            'company_ac_upi_id' => $validated['company_ac_upi_id'] ?? null,
            'bank_name' => $validated['bank_name'] ?? null,
            'bank_branch' => $validated['bank_branch'] ?? null,
            'bank_account_no' => $validated['bank_account_no'] ?? null,
            'bank_ifsc' => $validated['bank_ifsc'] ?? null,
            'logo_path' => $logoPath,
            'status' => (int) $validated['status'] === 1,
        ]);

        return redirect()
            ->route('company-information.index')
            ->with('success', 'Company information saved successfully.');
    }

    public function edit(CompanyInformation $companyInformation)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'edit'), 403);

        return view('company_information.edit', compact('companyInformation'));
    }

    public function update(Request $request, CompanyInformation $companyInformation)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'edit'), 403);

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'sub_heading' => ['nullable', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:2000'],
            'telephone' => ['required', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'gst_no' => ['nullable', 'string', 'max:50'],
            'company_ac_upi_id' => ['nullable', 'string', 'max:100'],
            'bank_name' => ['nullable', 'string', 'max:120'],
            'bank_branch' => ['nullable', 'string', 'max:120'],
            'bank_account_no' => ['nullable', 'string', 'max:120'],
            'bank_ifsc' => ['nullable', 'string', 'max:50'],
            'logo' => ['nullable', 'image', 'max:1024'],
            'status' => ['required', 'in:0,1'],
        ]);

        $logoPath = $companyInformation->logo_path;
        if ($request->hasFile('logo')) {
            if ($logoPath && File::exists(public_path($logoPath))) {
                File::delete(public_path($logoPath));
            }

            $file = $request->file('logo');
            $filename = (string) Str::uuid() . '.' . $file->getClientOriginalExtension();
            $targetDir = public_path('images/company-logos');
            if (! File::exists($targetDir)) {
                File::makeDirectory($targetDir, 0755, true);
            }
            $file->move($targetDir, $filename);
            $logoPath = 'images/company-logos/' . $filename;
        }

        $companyInformation->update([
            'company_name' => $validated['company_name'],
            'sub_heading' => $validated['sub_heading'] ?? null,
            'address' => $validated['address'],
            'telephone' => $validated['telephone'],
            'website' => $validated['website'] ?? null,
            'email' => $validated['email'] ?? null,
            'gst_no' => $validated['gst_no'] ?? null,
            'company_ac_upi_id' => $validated['company_ac_upi_id'] ?? null,
            'bank_name' => $validated['bank_name'] ?? null,
            'bank_branch' => $validated['bank_branch'] ?? null,
            'bank_account_no' => $validated['bank_account_no'] ?? null,
            'bank_ifsc' => $validated['bank_ifsc'] ?? null,
            'logo_path' => $logoPath,
            'status' => (int) $validated['status'] === 1,
        ]);

        return redirect()
            ->route('company-information.index')
            ->with('success', 'Company information updated successfully.');
    }

    public function destroy(CompanyInformation $companyInformation)
    {
        abort_unless($this->can(app(RolePermissionAccess::class), 'delete'), 403);

        if ($companyInformation->logo_path && File::exists(public_path($companyInformation->logo_path))) {
            File::delete(public_path($companyInformation->logo_path));
        }

        $companyInformation->delete();

        return redirect()
            ->route('company-information.index')
            ->with('success', 'Company information deleted successfully.');
    }

    private function can(RolePermissionAccess $access, string $action): bool
    {
        foreach (self::MODULE_NAMES as $moduleName) {
            if ($access->allows($moduleName, $action)) {
                return true;
            }
        }

        return false;
    }
}
