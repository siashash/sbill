@extends('headerfooter')

@section('content')
<div class="container mt-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($canAdd)
        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-0">Create Vehicle Jobcard</h5></div>
            <div class="card-body">
                <form action="{{ route('vehicle_jobcards.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="date">Date</label>
                            <input type="date" id="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required>
                            @error('date') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="veh_regno">Vehicle Reg No</label>
                            <input type="text" id="veh_regno" name="veh_regno" class="form-control text-uppercase" value="{{ old('veh_regno') }}" data-upper required>
                            @error('veh_regno') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="odo_reading">Odo Reading</label>
                            <input type="text" id="odo_reading" name="odo_reading" class="form-control text-uppercase" value="{{ old('odo_reading') }}" data-upper>
                            @error('odo_reading') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="time_in">Time In</label>
                            <input type="time" id="time_in" name="time_in" class="form-control" value="{{ old('time_in', date('H:i')) }}" required>
                            @error('time_in') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <!-- Inspection Checklist -->
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="body_condition">Body Condition</label>
                            <select id="body_condition" name="inspection_checklist[body_condition]" class="form-control">
                                <option value="Good" {{ old('inspection_checklist.body_condition', 'Good') == 'Good' ? 'selected' : '' }}>Good</option>
                                <option value="Scratch" {{ old('inspection_checklist.body_condition', 'Good') == 'Scratch' ? 'selected' : '' }}>Scratch</option>
                                <option value="Dent" {{ old('inspection_checklist.body_condition', 'Good') == 'Dent' ? 'selected' : '' }}>Dent</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="lights">Lights</label>
                            <select id="lights" name="inspection_checklist[lights]" class="form-control">
                                <option value="OK" {{ old('inspection_checklist.lights', 'OK') == 'OK' ? 'selected' : '' }}>OK</option>
                                <option value="Not Working" {{ old('inspection_checklist.lights', 'OK') == 'Not Working' ? 'selected' : '' }}>Not Working</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="tyres">Tyres</label>
                            <select id="tyres" name="inspection_checklist[tyres]" class="form-control">
                                <option value="Good" {{ old('inspection_checklist.tyres', 'Good') == 'Good' ? 'selected' : '' }}>Good</option>
                                <option value="Worn Out" {{ old('inspection_checklist.tyres', 'Good') == 'Worn Out' ? 'selected' : '' }}>Worn Out</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="oil_level">Engine Oil Level</label>
                            <select id="oil_level" name="inspection_checklist[oil_level]" class="form-control">
                                <option value="Good" {{ old('inspection_checklist.oil_level', 'Good') == 'Good' ? 'selected' : '' }}>Good</option>
                                <option value="Low" {{ old('inspection_checklist.oil_level', 'Good') == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="Dirty" {{ old('inspection_checklist.oil_level', 'Good') == 'Dirty' ? 'selected' : '' }}>Dirty</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="coolant_level">Coolant Level</label>
                            <select id="coolant_level" name="inspection_checklist[coolant_level]" class="form-control">
                                <option value="Low" {{ old('inspection_checklist.coolant_level', 'Low') == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="Medium" {{ old('inspection_checklist.coolant_level', 'Low') == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="Full" {{ old('inspection_checklist.coolant_level', 'Low') == 'Full' ? 'selected' : '' }}>Full</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="battery">Battery Condition</label>
                            <select id="battery" name="inspection_checklist[battery]" class="form-control">
                                <option value="Good" {{ old('inspection_checklist.battery', 'Good') == 'Good' ? 'selected' : '' }}>Good</option>
                                <option value="Medium" {{ old('inspection_checklist.battery', 'Good') == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="Bad" {{ old('inspection_checklist.battery', 'Good') == 'Bad' ? 'selected' : '' }}>Bad</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="brake_pads">Brake Pads</label>
                            <select id="brake_pads" name="inspection_checklist[brake_pads]" class="form-control">
                                <option value="OK" {{ old('inspection_checklist.brake_pads', 'OK') == 'OK' ? 'selected' : '' }}>OK</option>
                                <option value="Replace" {{ old('inspection_checklist.brake_pads', 'OK') == 'Replace' ? 'selected' : '' }}>Replace</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="suspension">Suspension</label>
                            <select id="suspension" name="inspection_checklist[suspension]" class="form-control">
                                <option value="OK" {{ old('inspection_checklist.suspension', 'OK') == 'OK' ? 'selected' : '' }}>OK</option>
                                <option value="Issue" {{ old('inspection_checklist.suspension', 'OK') == 'Issue' ? 'selected' : '' }}>Issue</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="ac_system">AC System-Cooling</label>
                            <select id="ac_system" name="inspection_checklist[ac_system]" class="form-control">
                                <option value="Good" {{ old('inspection_checklist.ac_system', 'Good') == 'Good' ? 'selected' : '' }}>Good</option>
                                <option value="Poor" {{ old('inspection_checklist.ac_system', 'Good') == 'Poor' ? 'selected' : '' }}>Poor</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="gas_level">Gas Level</label>
                            <select id="gas_level" name="inspection_checklist[gas_level]" class="form-control">
                                <option value="Full" {{ old('inspection_checklist.gas_level', 'Full') == 'Full' ? 'selected' : '' }}>Full</option>
                                <option value="Low" {{ old('inspection_checklist.gas_level', 'Full') == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="Medium" {{ old('inspection_checklist.gas_level', 'Full') == 'Medium' ? 'selected' : '' }}>Medium</option>
                            </select>
                        </div>
                    </div>

                    <div class="card mb-3" id="vehicleDetailsCard">
                        <div class="card-header"><strong>Vehicle Details</strong></div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <span class="fw-semibold me-2">Chassis No:</span>
                                        <span class="text-uppercase text-primary" id="veh_ch_no">-</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <span class="fw-semibold me-2">Brand:</span>
                                        <span class="text-uppercase text-success" id="veh_brand">-</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <span class="fw-semibold me-2">Model:</span>
                                        <span class="text-uppercase text-info" id="veh_model">-</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <span class="fw-semibold me-2">Type:</span>
                                        <span class="text-uppercase text-secondary" id="veh_type">-</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <span class="fw-semibold me-2">Mfg Year:</span>
                                        <span class="text-uppercase text-warning" id="veh_mfg_year">-</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <span class="fw-semibold me-2">Customer:</span>
                                        <span class="text-uppercase text-dark" id="veh_customer_name">-</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <span class="fw-semibold me-2">Mobile:</span>
                                        <span id="veh_mobile">-</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <span class="fw-semibold me-2">Place:</span>
                                        <span class="text-uppercase text-dark" id="veh_place">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label>Jobs</label>
                            <div class="border rounded p-2">
                                <div id="jobRows">
                                    @php $selectedJobs = old('jobs', []); @endphp
                                    @if (count($selectedJobs))
                                        @foreach ($selectedJobs as $idx => $jobId)
                                            <div class="d-flex gap-2 align-items-end mb-2 job-row">
                                                <div class="flex-grow-1">
                                                    <select name="jobs[]" class="form-control">
                                                        <option value="">Select Job</option>
                                                        @foreach ($serviceJobs as $job)
                                                            <option value="{{ $job->id }}" {{ (string) $jobId === (string) $job->id ? 'selected' : '' }}>
                                                                {{ $job->job_name }} @if ($job->amount > 0) ({{ number_format((float) $job->amount, 2) }}) @endif
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <button type="button" class="btn btn-outline-danger remove-job">Remove</button>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="d-flex gap-2 align-items-end mb-2 job-row">
                                            <div class="flex-grow-1">
                                                <select name="jobs[]" class="form-control">
                                                    <option value="">Select Job</option>
                                                    @foreach ($serviceJobs as $job)
                                                        <option value="{{ $job->id }}">
                                                            {{ $job->job_name }} @if ($job->amount > 0) ({{ number_format((float) $job->amount, 2) }}) @endif
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <button type="button" class="btn btn-outline-danger remove-job">Remove</button>
                                        </div>
                                    @endif
                                </div>
                                <button type="button" class="btn btn-sm btn-secondary" id="addJobRow">Add Job</button>
                                @if ($serviceJobs->isEmpty())
                                    <div class="text-muted mt-2">No vehicle service jobs found.</div>
                                @endif
                            </div>
                            @error('jobs') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="advisor_name">Technician Name</label>
                            <select id="advisor_name" name="advisor_name" class="form-control">
                                <option value="">Select Technician</option>
                                @foreach ($advisors as $advisor)
                                    <option value="{{ $advisor->Name }}" {{ old('advisor_name') == $advisor->Name ? 'selected' : '' }}>
                                        {{ $advisor->Name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('advisor_name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="remarks">Remarks</label>
                        <textarea id="remarks" name="remarks" class="form-control" rows="2">{{ old('remarks') }}</textarea>
                        @error('remarks') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label>Vehicle Body Report</label>
                        <input type="hidden" name="vehicle_body_report" id="vehicle_body_report" value="{{ old('vehicle_body_report') }}">
                        <div class="border rounded p-2">
                            <canvas id="vehicleBodyCanvas" width="700" height="350" style="max-width:100%; height:auto;"></canvas>
                            <div class="mt-2 d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-secondary" id="clearBodyMarks">Clear Marks</button>
                                <small class="text-muted">Click on the image to add damage marks.</small>
                            </div>
                        </div>
                        @error('vehicle_body_report') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Save Jobcard</button>
                </form>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header"><h5 class="mb-0">Vehicle Jobcard List</h5></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>JC No</th>
                            <th>Vehicle Reg No</th>
                            <th>Technician</th>
                            <th>Jobs</th>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vehicleJobcards as $jobcard)
                            @php $canModifyToday = optional($jobcard->date)->isToday(); @endphp
                            <tr>
                                <td>{{ $jobcard->id }}</td>
                                <td>{{ optional($jobcard->date)->format('Y-m-d') }}</td>
                                <td>{{ $jobcard->jcno }}</td>
                                <td>{{ $jobcard->veh_regno }}</td>
                                <td>{{ $jobcard->advisor_name }}</td>
                                <td>
                                    @php
                                        $jobs = $jobcard->jobs ?: [];
                                        $names = [];
                                        foreach ($jobs as $jobId) {
                                            if (isset($jobMap[$jobId])) {
                                                $names[] = $jobMap[$jobId];
                                            }
                                        }
                                    @endphp
                                    {{ implode(', ', $names) }}
                                </td>
                                <td>{{ $jobcard->time_in }}</td>
                                <td>{{ $jobcard->time_out ?? '-' }}</td>
                                <td class="text-nowrap">
                                    @if ($canEdit && $canModifyToday)
                                        <a href="{{ route('vehicle_jobcards.edit', $jobcard) }}" class="btn btn-sm btn-info">Edit</a>
                                    @elseif ($canEdit)
                                        <button type="button" class="btn btn-sm btn-secondary" disabled>Edit</button>
                                    @endif
                                    @if ($canDelete && $canModifyToday)
                                        <form action="{{ route('vehicle_jobcards.destroy', $jobcard) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this jobcard?')">Delete</button>
                                        </form>
                                    @elseif ($canDelete)
                                        <button type="button" class="btn btn-sm btn-secondary" disabled>Delete</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center">No vehicle jobcards found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const jobRows = document.getElementById('jobRows');
        const addJobRowBtn = document.getElementById('addJobRow');

        function bindRemoveButtons(scope) {
            const buttons = (scope || document).querySelectorAll('.remove-job');
            buttons.forEach((btn) => {
                btn.addEventListener('click', function () {
                    const row = btn.closest('.job-row');
                    if (row) {
                        row.remove();
                    }
                });
            });
        }

        function addJobRow() {
            const template = document.createElement('div');
            template.className = 'd-flex gap-2 align-items-end mb-2 job-row';
            template.innerHTML = `
                <div class="flex-grow-1">
                    <select name="jobs[]" class="form-control">
                        <option value="">Select Job</option>
                        @foreach ($serviceJobs as $job)
                            <option value="{{ $job->id }}">{{ $job->job_name }} @if ($job->amount > 0) ({{ number_format((float) $job->amount, 2) }}) @endif</option>
                        @endforeach
                    </select>
                </div>
                <button type="button" class="btn btn-outline-danger remove-job">Remove</button>
            `;
            jobRows.appendChild(template);
            bindRemoveButtons(template);
        }

        if (addJobRowBtn) {
            addJobRowBtn.addEventListener('click', addJobRow);
        }

        bindRemoveButtons();

        const regInput = document.getElementById('veh_regno');
        const detailsCard = document.getElementById('vehicleDetailsCard');
        const detailFields = {
            ch_no: document.getElementById('veh_ch_no'),
            brand: document.getElementById('veh_brand'),
            model: document.getElementById('veh_model'),
            type: document.getElementById('veh_type'),
            mfg_year: document.getElementById('veh_mfg_year'),
            customer_name: document.getElementById('veh_customer_name'),
            mobile_number: document.getElementById('veh_mobile'),
            place: document.getElementById('veh_place'),
        };

        function clearVehicleDetails() {
            Object.values(detailFields).forEach((field) => {
                if (field) field.textContent = '-';
            });
        }

        async function fetchVehicleDetails() {
            if (!regInput) return;
            const regno = (regInput.value || '').trim();
            if (!regno) {
                clearVehicleDetails();
                return;
            }
            try {
                const response = await fetch(`{{ route('vehicle_jobcards.by-reg-no') }}?regno=${encodeURIComponent(regno)}`);
                const payload = await response.json();
                if (!payload || !payload.data) {
                    clearVehicleDetails();
                    return;
                }
                const data = payload.data;
                if (detailFields.ch_no) detailFields.ch_no.textContent = data.ch_no || '-';
                if (detailFields.brand) detailFields.brand.textContent = data.brand || '-';
                if (detailFields.model) detailFields.model.textContent = data.model || '-';
                if (detailFields.type) detailFields.type.textContent = data.type || '-';
                if (detailFields.mfg_year) detailFields.mfg_year.textContent = data.mfg_year || '-';
                if (detailFields.customer_name) detailFields.customer_name.textContent = data.customer_name || '-';
                if (detailFields.mobile_number) detailFields.mobile_number.textContent = data.mobile_number || '-';
                if (detailFields.place) detailFields.place.textContent = data.place || '-';

                if (detailsCard) {
                    detailsCard.style.display = 'block';
                }
            } catch (e) {
                clearVehicleDetails();
            }
        }

        if (regInput) {
            regInput.addEventListener('change', fetchVehicleDetails);
            regInput.addEventListener('blur', fetchVehicleDetails);
            regInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    fetchVehicleDetails();
                }
            });
        }

        const canvas = document.getElementById('vehicleBodyCanvas');
        const input = document.getElementById('vehicle_body_report');
        if (!canvas || !input) {
            return;
        }

        const ctx = canvas.getContext('2d');
        const img = new Image();
        const fallback = "{{ asset('images/vehicle-body-top.svg') }}";
        img.onerror = function () {
            if (img.src !== fallback) {
                img.src = fallback;
            }
        };
        img.src = "{{ asset('images/vehicle-body-top.png') }}";

        let marks = [];
        try {
            const saved = JSON.parse(input.value || '[]');
            if (Array.isArray(saved)) {
                marks = saved;
            }
        } catch (e) {
            marks = [];
        }

        function draw() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
            ctx.fillStyle = '#dc2626';
            marks.forEach((mark) => {
                ctx.beginPath();
                ctx.arc(mark.x, mark.y, 6, 0, Math.PI * 2);
                ctx.fill();
            });
        }

        img.onload = draw;

        canvas.addEventListener('click', function (event) {
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            const x = (event.clientX - rect.left) * scaleX;
            const y = (event.clientY - rect.top) * scaleY;
            marks.push({ x: Math.round(x), y: Math.round(y) });
            input.value = JSON.stringify(marks);
            draw();
        });

        const clearBtn = document.getElementById('clearBodyMarks');
        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                marks = [];
                input.value = JSON.stringify(marks);
                draw();
            });
        }
    })();
</script>
@endpush
