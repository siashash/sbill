@extends('headerfooter')

@section('content')
<div class="container mt-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Technician Assignments</h5>
        @if ($canAdd)
            <a href="{{ route('technician-assignments.create') }}" class="btn btn-primary">Assign Technician</a>
        @endif
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Job Card No</th>
                            <th>Technician</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Remarks</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assignments as $assignment)
                            <tr>
                                <td>{{ $assignment->id }}</td>
                                <td>{{ $assignment->jobcard->jcno }}</td>
                                <td>{{ $assignment->technician->Name }}</td>
                                <td>{{ $assignment->assigned_date->format('Y-m-d') }}</td>
                                <td>
                                    <span class="badge {{ 
                                        $assignment->status == 'Completed' ? 'badge-success' : 
                                        ($assignment->status == 'In Progress' ? 'badge-info' : 'badge-warning') 
                                    }}" style="padding:4px 10px; border-radius:6px; font-size:12px;">
                                        {{ $assignment->status }}
                                    </span>
                                </td>
                                <td>{{ $assignment->remarks }}</td>
                                <td class="text-nowrap">
                                    @if ($canEdit)
                                        <a href="{{ route('technician-assignments.edit', $assignment) }}" class="btn btn-sm btn-info">Edit</a>
                                    @endif
                                    @if ($canDelete)
                                        <form action="{{ route('technician-assignments.destroy', $assignment) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this assignment?')">Delete</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center">No assignments found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
