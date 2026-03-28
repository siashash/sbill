@extends('headerfooter')

@section('content')
<div class="container mt-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($canAdd)
        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-0">Create Vehicle Service Job</h5></div>
            <div class="card-body">
                <form action="{{ route('vehicle_service_jobs.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-5 mb-3">
                            <label for="job_name">Job Name</label>
                            <input type="text" id="job_name" name="job_name" class="form-control text-uppercase" value="{{ old('job_name') }}" data-upper required>
                            @error('job_name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="amount">Amount</label>
                            <input type="number" step="0.01" min="0" id="amount" name="amount" class="form-control" value="{{ old('amount', '0.00') }}" required>
                            @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="is_active">Status</label>
                            <select id="is_active" name="is_active" class="form-control" required>
                                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('is_active') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-2 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header"><h5 class="mb-0">Vehicle Service Job List</h5></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Job Name</th>
                            <th class="text-end">Amount</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vehicleServiceJobs as $vehicleServiceJob)
                            <tr>
                                <td>{{ $vehicleServiceJob->id }}</td>
                                <td>{{ $vehicleServiceJob->job_name }}</td>
                                <td class="text-end">{{ number_format((float) $vehicleServiceJob->amount, 2) }}</td>
                                <td>
                                    <span class="badge {{ $vehicleServiceJob->is_active ? 'badge-success' : 'badge-secondary' }}"
                                          style="{{ $vehicleServiceJob->is_active ? 'background:#22c55e;color:#fff;' : 'background:#94a3b8;color:#fff;' }} padding:4px 10px; border-radius:6px; font-size:12px;">
                                        {{ $vehicleServiceJob->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    @if ($canEdit)
                                        <a href="{{ route('vehicle_service_jobs.edit', $vehicleServiceJob) }}" class="btn btn-sm btn-info">Edit</a>
                                    @endif
                                    @if ($canDelete)
                                        <form action="{{ route('vehicle_service_jobs.destroy', $vehicleServiceJob) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this job?')">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">No vehicle service jobs found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
