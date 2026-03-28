@extends('headerfooter')

@section('content')
<div class="container mt-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($canAdd)
        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-0">Create Technician Entry</h5></div>
            <div class="card-body">
                <form action="{{ route('technicians.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="Name">Name</label>
                            <input type="text" id="Name" name="Name" class="form-control text-uppercase" value="{{ old('Name') }}" data-upper required>
                            @error('Name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="Tech_Profile">Tech Profile</label>
                            <input list="profile_list" id="Tech_Profile" name="Tech_Profile" class="form-control text-uppercase" value="{{ old('Tech_Profile') }}" data-upper required>
                            <datalist id="profile_list">
                                @foreach($profiles as $profile)
                                    <option value="{{ $profile }}">
                                @endforeach
                            </datalist>
                            @error('Tech_Profile') <small class="text-danger">{{ $message }}</small> @enderror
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
        <div class="card-header"><h5 class="mb-0">Technician List</h5></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Profile</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($technicians as $technician)
                            <tr>
                                <td>{{ $technician->id }}</td>
                                <td>{{ $technician->Name }}</td>
                                <td>{{ $technician->Tech_Profile }}</td>
                                <td>
                                    <span class="badge {{ $technician->is_active ? 'badge-success' : 'badge-secondary' }}"
                                          style="{{ $technician->is_active ? 'background:#22c55e;color:#fff;' : 'background:#94a3b8;color:#fff;' }} padding:4px 10px; border-radius:6px; font-size:12px;">
                                        {{ $technician->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    @if ($canEdit)
                                        <a href="{{ route('technicians.edit', $technician) }}" class="btn btn-sm btn-info">Edit</a>
                                    @endif
                                    @if ($canDelete)
                                        <form action="{{ route('technicians.destroy', $technician) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this technician?')">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">No technicians found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
