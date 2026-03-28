@extends('headerfooter')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/company-information.css') }}">
@endpush

@section('content')
<div class="container mt-4">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($canAdd)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Create company information</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('company-information.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="company_name">Company name</label>
                            <input type="text" id="company_name" name="company_name"
                                   class="form-control" value="{{ old('company_name') }}" required>
                            @error('company_name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="sub_heading">Sub-heading</label>
                            <input type="text" id="sub_heading" name="sub_heading"
                                   class="form-control" value="{{ old('sub_heading') }}">
                            @error('sub_heading')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="address">Address with pincode</label>
                            <textarea id="address" name="address" rows="3" class="form-control" required>{{ old('address') }}</textarea>
                            @error('address')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="company_ac_upi_id">Company Ac UPI ID</label>
                            <input type="text" id="company_ac_upi_id" name="company_ac_upi_id"
                                   class="form-control" value="{{ old('company_ac_upi_id') }}">
                            @error('company_ac_upi_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telephone">Telephone number</label>
                            <input type="text" id="telephone" name="telephone"
                                   class="form-control" value="{{ old('telephone') }}" required>
                            @error('telephone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="website">Website</label>
                            <input type="text" id="website" name="website"
                                   class="form-control" value="{{ old('website') }}">
                            @error('website')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email">Email id</label>
                            <input type="email" id="email" name="email"
                                   class="form-control" value="{{ old('email') }}">
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="gst_no">GST no</label>
                            <input type="text" id="gst_no" name="gst_no"
                                   class="form-control" value="{{ old('gst_no') }}">
                            @error('gst_no')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="bank_name">Bank name</label>
                            <input type="text" id="bank_name" name="bank_name"
                                   class="form-control" value="{{ old('bank_name') }}">
                            @error('bank_name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="bank_branch">Branch</label>
                            <input type="text" id="bank_branch" name="bank_branch"
                                   class="form-control" value="{{ old('bank_branch') }}">
                            @error('bank_branch')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="bank_account_no">Acc. number</label>
                            <input type="text" id="bank_account_no" name="bank_account_no"
                                   class="form-control" value="{{ old('bank_account_no') }}">
                            @error('bank_account_no')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="bank_ifsc">IFSC</label>
                            <input type="text" id="bank_ifsc" name="bank_ifsc"
                                   class="form-control" value="{{ old('bank_ifsc') }}">
                            @error('bank_ifsc')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="logo">Logo (small size image)</label>
                            <input type="file" id="logo" name="logo" class="form-control">
                            @error('logo')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Save company information</button>
                </form>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Company information list</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 company-information-table">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Company name</th>
                            <th>Sub-heading</th>
                            <th>Address with pincode</th>
                            <th>Contact info</th>
                            <th>Company Ac UPI ID</th>
                            <th>Bank details</th>
                            <th>Logo</th>
                            <th>Status</th>
                            <th width="160">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($companies as $company)
                            <tr>
                                <td>{{ $company->id }}</td>
                                <td>{{ $company->company_name }}</td>
                                <td>{{ $company->sub_heading ?: '-' }}</td>
                                <td class="address-col">{{ $company->address }}</td>
                                <td class="contact-col">
                                    <div class="contact-row">
                                        <span><strong>Tel:</strong> {{ $company->telephone }}</span>
                                        <span><strong>Web:</strong> {{ $company->website ?: '-' }}</span>
                                    </div>
                                    <div class="contact-row">
                                        <span><strong>Email:</strong> {{ $company->email ?: '-' }}</span>
                                        <span><strong>GST:</strong> {{ $company->gst_no ?: '-' }}</span>
                                    </div>
                                </td>
                                <td>{{ $company->company_ac_upi_id ?: '-' }}</td>
                                <td class="bank-col">
                                    <div class="contact-row">
                                        <span><strong>Bank:</strong> {{ $company->bank_name ?: '-' }}</span>
                                        <span><strong>Branch:</strong> {{ $company->bank_branch ?: '-' }}</span>
                                    </div>
                                    <div class="contact-row">
                                        <span><strong>Acc:</strong> {{ $company->bank_account_no ?: '-' }}</span>
                                        <span><strong>IFSC:</strong> {{ $company->bank_ifsc ?: '-' }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if ($company->logo_path)
                                        <img src="{{ asset($company->logo_path) }}" alt="Logo" class="company-logo">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $company->status ? 'bg-success' : 'bg-danger' }}">
                                        {{ $company->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    @if ($canEdit)
                                        <a href="{{ route('company-information.edit', $company) }}"
                                           class="btn btn-sm btn-info">Edit</a>
                                    @endif

                                    @if ($canDelete)
                                        <form action="{{ route('company-information.destroy', $company) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">No company information found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
