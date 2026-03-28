@extends('headerfooter')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/company-information.css') }}">
@endpush

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Update company information</h5>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('company-information.update', $companyInformation) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="company_name">Company name</label>
                        <input type="text" id="company_name" name="company_name"
                               class="form-control" value="{{ old('company_name', $companyInformation->company_name) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="sub_heading">Sub-heading</label>
                        <input type="text" id="sub_heading" name="sub_heading"
                               class="form-control" value="{{ old('sub_heading', $companyInformation->sub_heading) }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="address">Address with pincode</label>
                        <textarea id="address" name="address" rows="3" class="form-control" required>{{ old('address', $companyInformation->address) }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="company_ac_upi_id">Company Ac UPI ID</label>
                        <input type="text" id="company_ac_upi_id" name="company_ac_upi_id"
                               class="form-control" value="{{ old('company_ac_upi_id', $companyInformation->company_ac_upi_id) }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="telephone">Telephone number</label>
                        <input type="text" id="telephone" name="telephone"
                               class="form-control" value="{{ old('telephone', $companyInformation->telephone) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website"
                               class="form-control" value="{{ old('website', $companyInformation->website) }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email">Email id</label>
                        <input type="email" id="email" name="email"
                               class="form-control" value="{{ old('email', $companyInformation->email) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="gst_no">GST no</label>
                        <input type="text" id="gst_no" name="gst_no"
                               class="form-control" value="{{ old('gst_no', $companyInformation->gst_no) }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="bank_name">Bank name</label>
                        <input type="text" id="bank_name" name="bank_name"
                               class="form-control" value="{{ old('bank_name', $companyInformation->bank_name) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="bank_branch">Branch</label>
                        <input type="text" id="bank_branch" name="bank_branch"
                               class="form-control" value="{{ old('bank_branch', $companyInformation->bank_branch) }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="bank_account_no">Acc. number</label>
                        <input type="text" id="bank_account_no" name="bank_account_no"
                               class="form-control" value="{{ old('bank_account_no', $companyInformation->bank_account_no) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="bank_ifsc">IFSC</label>
                        <input type="text" id="bank_ifsc" name="bank_ifsc"
                               class="form-control" value="{{ old('bank_ifsc', $companyInformation->bank_ifsc) }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="logo">Logo (small size image)</label>
                        <input type="file" id="logo" name="logo" class="form-control">
                        @if ($companyInformation->logo_path)
                            <div class="mt-2">
                                <img src="{{ asset($companyInformation->logo_path) }}" alt="Logo" class="company-logo">
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="1" {{ old('status', $companyInformation->status ? '1' : '0') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status', $companyInformation->status ? '1' : '0') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update company information</button>
                <a href="{{ route('company-information.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
