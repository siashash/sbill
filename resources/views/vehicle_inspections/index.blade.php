@extends('headerfooter')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Inspection & Estimate</h2>
        <a href="{{ route('vehicle-inspections.create') }}" class="btn btn-primary">Create New Inspection</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Job Card No</th>
                            <th>Vehicle Reg No</th>
                            <th>Estimate Cost</th>
                            <th>Approved</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inspections as $inspection)
                            <tr>
                                <td>{{ $inspection->id }}</td>
                                <td>{{ $inspection->jobcard->jcno }}</td>
                                <td>{{ $inspection->jobcard->veh_regno }}</td>
                                <td>{{ number_format($inspection->estimate_cost, 2) }}</td>
                                <td>
                                    @if ($inspection->customer_approved)
                                        <span class="badge bg-success">Yes</span>
                                    @else
                                        <span class="badge bg-danger">No</span>
                                    @endif
                                </td>
                                <td>{{ $inspection->created_at->format('d-m-Y H:i') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('vehicle-inspections.show', $inspection->id) }}" class="btn btn-info"><i class="fa fa-eye"></i></a>
                                        <a href="{{ route('vehicle-inspections.edit', $inspection->id) }}" class="btn btn-warning"><i class="fa fa-edit"></i></a>
                                        <form action="{{ route('vehicle-inspections.destroy', $inspection->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No inspections found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
