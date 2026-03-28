@extends('headerfooter')

@section('content')
<style>
    .customer-approval-wrapper {
        --estimate-input-height: calc(1.5em + 1rem + 2px);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px 20px;
        padding: 0 1rem;
        height: var(--estimate-input-height);
        min-height: var(--estimate-input-height);
        margin-top: 0.5rem;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        background-color: #f8f9fa;
    }
    .customer-approval-wrapper .form-check {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
    }
    .customer-approval-wrapper .form-check.form-switch {
        padding-left: 0;
    }
    .customer-approval-wrapper .form-check-label {
        font-size: 1.2rem;
        font-weight: 700;
        margin-left: 0;
        line-height: 1.3;
        cursor: pointer;
    }
    .customer-approval-wrapper .form-check-input {
        width: 3.5em;
        height: 1.7em;
        margin-left: 0;
        margin-right: 8px;
        float: none;
        position: static;
        cursor: pointer;
    }
    .customer-approval-wrapper .text-muted {
        flex: 1 1 220px;
        min-width: 200px;
    }
    .approval-column-label {
        display: block;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    .jobcard-select {
        max-width: 420px;
    }
</style>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Edit Inspection & Estimate</h2>
        <a href="{{ route('vehicle-inspections.index') }}" class="btn btn-secondary">Back to List</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vehicle-inspections.update', $vehicle_inspection->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-12">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fa fa-list-alt"></i> Job Card Selection</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="jobcard_id">Select Job Card</label>
                            <select name="jobcard_id" id="jobcard_id" class="form-control form-select jobcard-select" required>
                                <option value="">-- Select Job Card --</option>
                                @foreach ($jobcards as $jobcard)
                                    <option value="{{ $jobcard->id }}" {{ old('jobcard_id', $vehicle_inspection->jobcard_id) == $jobcard->id ? 'selected' : '' }}>
                                        {{ $jobcard->jcno }} ({{ $jobcard->veh_regno }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Job Card Details (Hidden until selected) -->
        <div id="jobcard_details" class="card mb-4 shadow-sm" style="display: none;">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fa fa-info-circle"></i> Job Card Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-2"><strong>Job Card No:</strong> <span id="detail_jcno"></span></div>
                    <div class="col-md-3 mb-2"><strong>Date:</strong> <span id="detail_date"></span></div>
                    <div class="col-md-3 mb-2"><strong>Reg No:</strong> <span id="detail_regno"></span></div>
                    <div class="col-md-3 mb-2"><strong>Odo Reading:</strong> <span id="detail_odo"></span></div>
                    <div class="col-md-3 mb-2"><strong>Advisor:</strong> <span id="detail_advisor"></span></div>
                    <div class="col-md-9 mb-2"><strong>Remarks:</strong> <span id="detail_remarks"></span></div>
                </div>
            </div>
        </div>

        <!-- Inspection & Estimate Details - Tabbed View -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-dark text-white p-0">
                <ul class="nav nav-tabs card-header-tabs m-0" id="inspectionTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active text-success fw-bold py-3 px-4" id="services-tab" data-toggle="tab" href="#services" role="tab" aria-controls="services" aria-selected="true">
                            <i class="fa fa-wrench"></i> Required Services
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-warning fw-bold py-3 px-4" id="spares-tab" data-toggle="tab" href="#spares" role="tab" aria-controls="spares" aria-selected="false">
                            <i class="fa fa-cog"></i> Required Spare Items
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="inspectionTabsContent">
                    <!-- Services Tab -->
                    <div class="tab-pane fade show active" id="services" role="tabpanel" aria-labelledby="services-tab">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle" id="services_table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Service Job</th>
                                        <th width="250">Amount</th>
                                        <th width="100">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($vehicle_inspection->services as $index => $service)
                                        <tr class="service-row">
                                            <td>
                                                <select name="services[{{ $index }}][service_job_id]" class="form-control form-select service-select">
                                                    <option value="">-- Select Service --</option>
                                                    @foreach ($serviceJobs as $job)
                                                        <option value="{{ $job->id }}" {{ $service->service_job_id == $job->id ? 'selected' : '' }} data-amount="{{ $job->amount }}">{{ $job->job_name }}</option>
                                                    @endforeach
                                                    <option value="other" {{ is_null($service->service_job_id) ? 'selected' : '' }}>Other (Manual Entry)</option>
                                                </select>
                                                <input type="text" name="services[{{ $index }}][service_name]" class="form-control mt-1 service-name-input" placeholder="Service Name" value="{{ $service->service_name }}" style="{{ is_null($service->service_job_id) ? '' : 'display:none;' }}">
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rs.</span>
                                                    <input type="number" name="services[{{ $index }}][amount]" class="form-control service-amount" step="0.01" value="{{ $service->amount }}">
                                                </div>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="fa fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="service-row">
                                            <td>
                                                <select name="services[0][service_job_id]" class="form-control form-select service-select">
                                                    <option value="">-- Select Service --</option>
                                                    @foreach ($serviceJobs as $job)
                                                        <option value="{{ $job->id }}" data-amount="{{ $job->amount }}">{{ $job->job_name }}</option>
                                                    @endforeach
                                                    <option value="other">Other (Manual Entry)</option>
                                                </select>
                                                <input type="text" name="services[0][service_name]" class="form-control mt-1 service-name-input" placeholder="Service Name" style="display:none;">
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rs.</span>
                                                    <input type="number" name="services[0][amount]" class="form-control service-amount" step="0.01" value="0.00">
                                                </div>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="fa fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3">
                                            <button type="button" class="btn btn-info" id="add_service_row"><i class="fa fa-plus"></i> Add Service</button>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Spares Tab -->
                    <div class="tab-pane fade" id="spares" role="tabpanel" aria-labelledby="spares-tab">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle" id="spares_table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Spare Item</th>
                                        <th width="120">Qty</th>
                                        <th width="180">Unit Price</th>
                                        <th width="200">Total</th>
                                        <th width="100">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($vehicle_inspection->spares as $index => $spare)
                                        <tr class="spare-row">
                                            <td>
                                                <select name="spares[{{ $index }}][product_id]" class="form-control form-select spare-select">
                                                    <option value="">-- Select Spare --</option>
                                                    @foreach ($products as $product)
                                                        <option value="{{ $product->id }}" {{ $spare->product_id == $product->id ? 'selected' : '' }} data-price="{{ $product->primary_uom_price }}">{{ $product->product_name }} ({{ $product->product_code }})</option>
                                                    @endforeach
                                                    <option value="other" {{ is_null($spare->product_id) ? 'selected' : '' }}>Other (Manual Entry)</option>
                                                </select>
                                                <input type="text" name="spares[{{ $index }}][spare_name]" class="form-control mt-1 spare-name-input" placeholder="Spare Name" value="{{ $spare->spare_name }}" style="{{ is_null($spare->product_id) ? '' : 'display:none;' }}">
                                            </td>
                                            <td>
                                                <input type="number" name="spares[{{ $index }}][quantity]" class="form-control spare-qty" step="0.01" value="{{ $spare->quantity }}">
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rs.</span>
                                                    <input type="number" name="spares[{{ $index }}][unit_price]" class="form-control spare-price" step="0.01" value="{{ $spare->unit_price }}">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rs.</span>
                                                    <input type="number" name="spares[{{ $index }}][total_price]" class="form-control spare-total" step="0.01" value="{{ $spare->total_price }}" readonly>
                                                </div>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="fa fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="spare-row">
                                            <td>
                                                <select name="spares[0][product_id]" class="form-control form-select spare-select">
                                                    <option value="">-- Select Spare --</option>
                                                    @foreach ($products as $product)
                                                        <option value="{{ $product->id }}" data-price="{{ $product->primary_uom_price }}">{{ $product->product_name }} ({{ $product->product_code }})</option>
                                                    @endforeach
                                                    <option value="other">Other (Manual Entry)</option>
                                                </select>
                                                <input type="text" name="spares[0][spare_name]" class="form-control mt-1 spare-name-input" placeholder="Spare Name" style="display:none;">
                                            </td>
                                            <td>
                                                <input type="number" name="spares[0][quantity]" class="form-control spare-qty" step="0.01" value="1.00">
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rs.</span>
                                                    <input type="number" name="spares[0][unit_price]" class="form-control spare-price" step="0.01" value="0.00">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rs.</span>
                                                    <input type="number" name="spares[0][total_price]" class="form-control spare-total" step="0.01" value="0.00" readonly>
                                                </div>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="fa fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5">
                                            <button type="button" class="btn btn-info" id="add_spare_row"><i class="fa fa-plus"></i> Add Spare Item</button>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="fa fa-calculator"></i> Final Estimate</h5>
            </div>
            <div class="card-body">
                <div class="form-group mb-4">
                    <label for="inspection_notes">Inspection Notes</label>
                    <textarea name="inspection_notes" id="inspection_notes" class="form-control" rows="3" placeholder="Enter inspection summary or findings...">{{ old('inspection_notes', $vehicle_inspection->inspection_notes) }}</textarea>
                </div>
                <div class="row align-items-end">
                    <div class="col-md-4 mb-3">
                        <label for="estimate_cost" class="fw-bold">Total Estimated Cost</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-primary text-white">Rs.</span>
                            <input type="number" name="estimate_cost" id="estimate_cost" class="form-control fw-bold text-primary" step="0.01" value="{{ old('estimate_cost', $vehicle_inspection->estimate_cost) }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-8 mb-3">
                        <label for="customer_approved" class="approval-column-label">Customer Approval</label>
                        <div class="customer-approval-wrapper">
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" id="customer_approved" name="customer_approved" value="1" {{ old('customer_approved', $vehicle_inspection->customer_approved) ? 'checked' : '' }}>
                                <label class="form-check-label" for="customer_approved">
                                    Customer Approved
                                </label>
                            </div>
                            <span class="text-muted small ms-auto"><i class="fa fa-info-circle"></i> Toggle if the customer has already agreed to this estimate.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer text-end bg-white py-3">
                <button type="submit" class="btn btn-primary btn-lg px-5 shadow-sm"><i class="fa fa-save"></i> Update Inspection & Estimate</button>
            </div>
        </div>
    </form>
</div>

<script src="{{ asset('js/jquery.min.js') }}"></script>
<script>
    $(document).ready(function() {
        let serviceIndex = {{ count($vehicle_inspection->services) ?: 1 }};
        let spareIndex = {{ count($vehicle_inspection->spares) ?: 1 }};

        function calculateTotals() {
            let total = 0;
            $('.service-amount').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
            $('.spare-total').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
            $('#estimate_cost').val(total.toFixed(2));
        }

        function refreshUniqueOptions(selectSelector) {
            let selectedValues = [];

            $(selectSelector).each(function() {
                let value = $(this).val();
                if (value && value !== 'other') {
                    selectedValues.push(value);
                }
            });

            $(selectSelector).each(function() {
                let currentValue = $(this).val();

                $(this).find('option').each(function() {
                    let optionValue = $(this).attr('value');
                    let shouldDisable = optionValue &&
                        optionValue !== 'other' &&
                        optionValue !== currentValue &&
                        selectedValues.includes(optionValue);

                    $(this).prop('disabled', shouldDisable);
                });
            });
        }

        function isDuplicateSelection(selectSelector, currentSelect, value) {
            if (!value || value === 'other') {
                return false;
            }

            let duplicateFound = false;
            $(selectSelector).not(currentSelect).each(function() {
                if ($(this).val() === value) {
                    duplicateFound = true;
                    return false;
                }
            });

            return duplicateFound;
        }

        // Add Service Row
        $('#add_service_row').click(function() {
            let newRow = `
                <tr class="service-row">
                    <td>
                        <select name="services[${serviceIndex}][service_job_id]" class="form-control service-select">
                            <option value="">-- Select Service --</option>
                            @foreach ($serviceJobs as $job)
                                <option value="{{ $job->id }}" data-amount="{{ $job->amount }}">{{ $job->job_name }}</option>
                            @endforeach
                            <option value="other">Other (Manual Entry)</option>
                        </select>
                        <input type="text" name="services[${serviceIndex}][service_name]" class="form-control mt-1 service-name-input" placeholder="Service Name" style="display:none;">
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-text">Rs.</span>
                            <input type="number" name="services[${serviceIndex}][amount]" class="form-control service-amount" step="0.01" value="0.00">
                        </div>
                    </td>
                    <td>
                        <button type="button" class="btn btn-outline-danger btn-sm remove-row" aria-label="Delete service row"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>
            `;
            $('#services_table tbody').append(newRow);
            serviceIndex++;
        });

        // Add Spare Row
        $('#add_spare_row').click(function() {
            let newRow = `
                <tr class="spare-row">
                    <td>
                        <select name="spares[${spareIndex}][product_id]" class="form-control spare-select">
                            <option value="">-- Select Spare --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->primary_uom_price }}">{{ $product->product_name }} ({{ $product->product_code }})</option>
                            @endforeach
                            <option value="other">Other (Manual Entry)</option>
                        </select>
                        <input type="text" name="spares[${spareIndex}][spare_name]" class="form-control mt-1 spare-name-input" placeholder="Spare Name" style="display:none;">
                    </td>
                    <td>
                        <input type="number" name="spares[${spareIndex}][quantity]" class="form-control spare-qty" step="0.01" value="1.00">
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-text">Rs.</span>
                            <input type="number" name="spares[${spareIndex}][unit_price]" class="form-control spare-price" step="0.01" value="0.00">
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-text">Rs.</span>
                            <input type="number" name="spares[${spareIndex}][total_price]" class="form-control spare-total" step="0.01" value="0.00" readonly>
                        </div>
                    </td>
                    <td>
                        <button type="button" class="btn btn-outline-danger btn-sm remove-row" aria-label="Delete spare row"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>
            `;
            $('#spares_table tbody').append(newRow);
            spareIndex++;
        });

        // Handle Service Selection
        $(document).on('change', '.service-select', function() {
            let row = $(this).closest('tr');
            let selected = $(this).find('option:selected');
            let nameInput = row.find('.service-name-input');
            let amountInput = row.find('.service-amount');
            let selectedValue = $(this).val();

            if (isDuplicateSelection('.service-select', this, selectedValue)) {
                alert('This service job is already added.');
                $(this).val('');
                selected = $(this).find('option:selected');
                selectedValue = '';
            }

            if (selectedValue === 'other') {
                nameInput.show().attr('required', true);
                nameInput.val('');
            } else if (selectedValue !== '') {
                nameInput.hide().attr('required', false);
                nameInput.val(selected.text());
                amountInput.val(selected.data('amount'));
            } else {
                nameInput.hide().attr('required', false);
                nameInput.val('');
                amountInput.val('0.00');
            }
            refreshUniqueOptions('.service-select');
            calculateTotals();
        });

        // Handle Spare Selection
        $(document).on('change', '.spare-select', function() {
            let row = $(this).closest('tr');
            let selected = $(this).find('option:selected');
            let nameInput = row.find('.spare-name-input');
            let priceInput = row.find('.spare-price');
            let qtyInput = row.find('.spare-qty');
            let totalInput = row.find('.spare-total');
            let selectedValue = $(this).val();

            if (isDuplicateSelection('.spare-select', this, selectedValue)) {
                alert('This spare item is already added.');
                $(this).val('');
                selected = $(this).find('option:selected');
                selectedValue = '';
            }

            if (selectedValue === 'other') {
                nameInput.show().attr('required', true);
                nameInput.val('');
            } else if (selectedValue !== '') {
                nameInput.hide().attr('required', false);
                nameInput.val(selected.text());
                priceInput.val(selected.data('price'));
                let qty = parseFloat(qtyInput.val()) || 0;
                let price = parseFloat(selected.data('price')) || 0;
                totalInput.val((qty * price).toFixed(2));
            } else {
                nameInput.hide().attr('required', false);
                nameInput.val('');
                priceInput.val('0.00');
                totalInput.val('0.00');
            }
            refreshUniqueOptions('.spare-select');
            calculateTotals();
        });

        // Handle Quantity/Price changes
        $(document).on('input', '.spare-qty, .spare-price', function() {
            let row = $(this).closest('tr');
            let qty = parseFloat(row.find('.spare-qty').val()) || 0;
            let price = parseFloat(row.find('.spare-price').val()) || 0;
            row.find('.spare-total').val((qty * price).toFixed(2));
            calculateTotals();
        });

        $(document).on('input', '.service-amount', function() {
            calculateTotals();
        });

        // Remove Row
        $(document).on('click', '.remove-row', function() {
            $(this).closest('tr').remove();
            refreshUniqueOptions('.service-select');
            refreshUniqueOptions('.spare-select');
            calculateTotals();
        });

        $('#jobcard_id').on('change', function() {
            var jobcardId = $(this).val();
            if (jobcardId) {
                $.ajax({
                    url: '/api/jobcards/' + jobcardId,
                    type: 'GET',
                    success: function(data) {
                        $('#detail_jcno').text(data.jcno);
                        $('#detail_date').text(data.date);
                        $('#detail_regno').text(data.veh_regno);
                        $('#detail_odo').text(data.odo_reading);
                        $('#detail_advisor').text(data.advisor_name);
                        $('#detail_remarks').text(data.remarks || 'No remarks');
                        $('#jobcard_details').slideDown();
                    },
                    error: function() {
                        alert('Could not fetch jobcard details');
                    }
                });
            } else {
                $('#jobcard_details').slideUp();
            }
        });

        // Trigger change if there's an initial value (which is true in edit mode)
        if ($('#jobcard_id').val()) {
            $('#jobcard_id').trigger('change');
        }

        refreshUniqueOptions('.service-select');
        refreshUniqueOptions('.spare-select');
        calculateTotals();
    });
</script>
@endsection
