@extends('headerfooter')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Inspection & Estimate Details</h2>
        <div>
            <button onclick="window.print()" class="btn btn-info me-2">Print Estimate</button>
            <a href="{{ route('vehicle-inspections.edit', $vehicle_inspection->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('vehicle-inspections.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>

    <style>
        @media print {
            .btn, .card-header, .card-footer, header, footer, .navbar, .sidebar {
                display: none !important;
            }
            .card {
                border: none !important;
            }
            .container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .print-header {
                display: block !important;
                text-align: center;
                margin-bottom: 20px;
                border-bottom: 2px solid #000;
                padding-bottom: 10px;
            }
            .table-bordered th, .table-bordered td {
                border: 1px solid #000 !important;
            }
        }
        .print-header {
            display: none;
        }
    </style>

    <div class="print-header">
        <h1>VEHICLE INSPECTION & ESTIMATE</h1>
        <p>Job Card No: {{ $vehicle_inspection->jobcard->jcno }} | Reg No: {{ $vehicle_inspection->jobcard->veh_regno }}</p>
    </div>

    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Job Card Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-2"><strong>Job Card No:</strong> {{ $vehicle_inspection->jobcard->jcno }}</div>
                        <div class="col-md-3 mb-2"><strong>Date:</strong> {{ $vehicle_inspection->jobcard->date ? $vehicle_inspection->jobcard->date->format('d-m-Y') : 'N/A' }}</div>
                        <div class="col-md-3 mb-2"><strong>Reg No:</strong> {{ $vehicle_inspection->jobcard->veh_regno }}</div>
                        <div class="col-md-3 mb-2"><strong>Odo Reading:</strong> {{ $vehicle_inspection->jobcard->odo_reading }}</div>
                        <div class="col-md-3 mb-2"><strong>Advisor:</strong> {{ $vehicle_inspection->jobcard->advisor_name }}</div>
                        <div class="col-md-9 mb-2"><strong>Remarks:</strong> {{ $vehicle_inspection->jobcard->remarks ?: 'No remarks' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Required Services</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Service Name</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vehicle_inspection->services as $index => $service)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $service->service_name }}</td>
                                    <td class="text-end">Rs. {{ number_format($service->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center">No services recorded.</td></tr>
                            @endforelse
                        </tbody>
                        @if($vehicle_inspection->services->count() > 0)
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="2" class="text-end">Service Total:</th>
                                    <th class="text-end">Rs. {{ number_format($vehicle_inspection->services->sum('amount'), 2) }}</th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Required Spare Items</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Spare Item</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vehicle_inspection->spares as $index => $spare)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $spare->spare_name }}</td>
                                    <td class="text-center">{{ number_format($spare->quantity, 2) }}</td>
                                    <td class="text-end">Rs. {{ number_format($spare->unit_price, 2) }}</td>
                                    <td class="text-end">Rs. {{ number_format($spare->total_price, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">No spare items recorded.</td></tr>
                            @endforelse
                        </tbody>
                        @if($vehicle_inspection->spares->count() > 0)
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="4" class="text-end">Spare Total:</th>
                                    <th class="text-end">Rs. {{ number_format($vehicle_inspection->spares->sum('total_price'), 2) }}</th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Final Summary & Approval</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="fw-bold">Inspection Notes:</h6>
                        <div class="p-3 bg-light border rounded">
                            {!! nl2br(e($vehicle_inspection->inspection_notes)) ?: '<em>No notes recorded.</em>' !!}
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="fw-bold text-dark mb-0">TOTAL ESTIMATED COST:</h4>
                            <p class="display-6 text-primary fw-bold">Rs. {{ number_format($vehicle_inspection->estimate_cost, 2) }}</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <h6 class="fw-bold mb-2">Approval Status:</h6>
                            @if ($vehicle_inspection->customer_approved)
                                <span class="badge bg-success fs-5 p-2 px-4">APPROVED BY CUSTOMER</span>
                            @else
                                <span class="badge bg-danger fs-5 p-2 px-4">PENDING APPROVAL</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-footer text-muted small d-flex justify-content-between">
                    <span>Created: {{ $vehicle_inspection->created_at->format('d-m-Y H:i') }}</span>
                    <span>Last Updated: {{ $vehicle_inspection->updated_at->format('d-m-Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
