@extends('headerfooter')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header"><h5 class="mb-0">Edit Technician Entry</h5></div>
        <div class="card-body">
            <form action="{{ route('technicians.update', $technician) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="Name">Name</label>
                        <input type="text" id="Name" name="Name" class="form-control text-uppercase" value="{{ old('Name', $technician->Name) }}" data-upper required>
                        @error('Name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="Tech_Profile">Tech Profile</label>
                        <input type="text" id="Tech_Profile" name="Tech_Profile" class="form-control text-uppercase" value="{{ old('Tech_Profile', $technician->Tech_Profile) }}" data-upper required>
                        @error('Tech_Profile') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="is_active">Status</label>
                        <select id="is_active" name="is_active" class="form-control" required>
                            <option value="1" {{ old('is_active', (string) $technician->is_active) == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('is_active', (string) $technician->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('is_active') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update Technician</button>
                <a href="{{ route('technicians.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
@endsection
