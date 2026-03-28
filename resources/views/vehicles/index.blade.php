@extends('headerfooter')

@section('content')
<div class="container mt-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
        <h4>Vehicle List</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('vehicles.create') }}" class="btn btn-primary">Vehicle Entry</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form class="card mb-3" method="get" action="{{ route('vehicles.index') }}">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <label class="form-label">Search VR No</label>
                    <input type="text" name="vr_no" value="{{ request('vr_no') }}" class="form-control text-upper" data-upper>
                </div>
                <div class="col-md-4 mb-2">
                    <label class="form-label">Search Mobile Number</label>
                    <input type="text" name="mobile_number" value="{{ request('mobile_number') }}" class="form-control">
                </div>
                <div class="col-md-4 mb-2 d-flex align-items-end">
                    <button class="btn btn-secondary me-2" type="submit">Search</button>
                    <a href="{{ route('vehicles.index') }}" class="btn btn-light">Reset</a>
                </div>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>VR No</th>
                            <th>Ch No</th>
                            <th>Brand</th>
                            <th>Model</th>
                            <th>Type</th>
                            <th>MFG Year</th>
                            <th>Customer Name</th>
                            <th>Mobile</th>
                            <th>Place</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vehicles as $vehicle)
                            <tr>
                                <td>{{ $vehicle->vr_no }}</td>
                                <td>{{ $vehicle->ch_no }}</td>
                                <td>{{ $vehicle->brand }}</td>
                                <td>{{ $vehicle->model }}</td>
                                <td>{{ strtoupper($vehicle->type) }}</td>
                                <td>{{ $vehicle->mfg_year }}</td>
                                <td>{{ $vehicle->customer_name }}</td>
                                <td>{{ $vehicle->mobile_number }}</td>
                                <td>{{ $vehicle->place }}</td>
                                <td class="d-flex gap-2">
                                    <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-sm btn-info">Edit</a>
                                    <form method="post" action="{{ route('vehicles.destroy', $vehicle) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this vehicle?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">No vehicles found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
