@extends('headerfooter')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header"><h5 class="mb-0">Edit Assignment</h5></div>
        <div class="card-body">
            <form action="{{ route('technician-assignments.update', $technician_assignment) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="jobcard_id">Job Card</label>
                        <select id="jobcard_id" name="jobcard_id" class="form-control" required>
                            <option value="">Select Job Card</option>
                            @foreach ($jobcards as $jobcard)
                                <option value="{{ $jobcard->id }}" {{ old('jobcard_id', $technician_assignment->jobcard_id) == $jobcard->id ? 'selected' : '' }}>
                                    {{ $jobcard->jcno }} ({{ $jobcard->veh_regno }})
                                </option>
                            @endforeach
                        </select>
                        @error('jobcard_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="technician_id">Technician</label>
                        <select id="technician_id" name="technician_id" class="form-control" required>
                            <option value="">Select Technician</option>
                            @foreach ($technicians as $technician)
                                <option value="{{ $technician->id }}" {{ old('technician_id', $technician_assignment->technician_id) == $technician->id ? 'selected' : '' }}>
                                    {{ $technician->Name }} ({{ $technician->Tech_Profile }})
                                </option>
                            @endforeach
                        </select>
                        @error('technician_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="assigned_date">Assigned Date</label>
                        <input type="date" id="assigned_date" name="assigned_date" class="form-control" value="{{ old('assigned_date', $technician_assignment->assigned_date->format('Y-m-d')) }}" required>
                        @error('assigned_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="status">Status</label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="Pending" {{ old('status', $technician_assignment->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="In Progress" {{ old('status', $technician_assignment->status) == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Completed" {{ old('status', $technician_assignment->status) == 'Completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="remarks">Remarks</label>
                    <textarea id="remarks" name="remarks" class="form-control" rows="3">{{ old('remarks', $technician_assignment->remarks) }}</textarea>
                    @error('remarks') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update Assignment</button>
                <a href="{{ route('technician-assignments.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
