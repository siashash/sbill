@extends('headerfooter')

@section('content')
<div class="container mt-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h4>Edit Vehicle</h4>
        <a href="{{ route('vehicles.index') }}" class="btn btn-light">View</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('vehicles.update', $vehicle) }}" method="post">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">VR No</label>
                        <input type="text" name="vr_no" class="form-control text-upper" value="{{ old('vr_no', $vehicle->vr_no) }}" data-upper required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Ch No</label>
                        <input type="text" name="ch_no" class="form-control text-upper" value="{{ old('ch_no', $vehicle->ch_no) }}" data-upper required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Brand</label>
                        <input type="text" name="brand" class="form-control text-upper" value="{{ old('brand', $vehicle->brand) }}" data-upper required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Model</label>
                        <input type="text" name="model" class="form-control text-upper" value="{{ old('model', $vehicle->model) }}" data-upper required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-control" required>
                            <option value="petrol" @selected(old('type', $vehicle->type) === 'petrol')>Petrol</option>
                            <option value="diesel" @selected(old('type', $vehicle->type) === 'diesel')>Diesel</option>
                            <option value="ev" @selected(old('type', $vehicle->type) === 'ev')>EV</option>
                            <option value="cng" @selected(old('type', $vehicle->type) === 'cng')>CNG</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">MFG Year</label>
                        <input type="number" name="mfg_year" class="form-control" value="{{ old('mfg_year', $vehicle->mfg_year) }}" min="1900" max="{{ date('Y') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Customer Name</label>
                        <input type="text" name="customer_name" class="form-control text-upper" value="{{ old('customer_name', $vehicle->customer_name) }}" data-upper required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="text" name="mobile_number" class="form-control" value="{{ old('mobile_number', $vehicle->mobile_number) }}" maxlength="10" inputmode="numeric" pattern="\\d{10}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Place</label>
                        <input type="text" name="place" class="form-control text-upper" value="{{ old('place', $vehicle->place) }}" data-upper required>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">Update Vehicle</button>
            </form>
        </div>
    </div>
</div>
@endsection
