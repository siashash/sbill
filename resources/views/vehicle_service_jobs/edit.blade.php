@extends('headerfooter')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header"><h5 class="mb-0">Edit Vehicle Service Job</h5></div>
        <div class="card-body">
            <form action="{{ route('vehicle_service_jobs.update', $vehicle_service_job) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label for="job_name">Job Name</label>
                        <input type="text" id="job_name" name="job_name" class="form-control text-uppercase" value="{{ old('job_name', $vehicle_service_job->job_name) }}" data-upper required>
                        @error('job_name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="amount">Amount</label>
                        <input type="number" step="0.01" min="0" id="amount" name="amount" class="form-control" value="{{ old('amount', number_format((float) $vehicle_service_job->amount, 2, '.', '')) }}" required>
                        @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="is_active">Status</label>
                        <select id="is_active" name="is_active" class="form-control" required>
                            <option value="1" {{ old('is_active', (string) $vehicle_service_job->is_active) == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active', (string) $vehicle_service_job->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('is_active') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Job</button>
                <a href="{{ route('vehicle_service_jobs.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
