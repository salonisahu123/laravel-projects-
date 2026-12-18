@extends('layouts.master')

@section('title') Send Manual Alert @endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Send Manual Broadcast Alert</h4>
        </div>
    </div>
</div>

@php
    $business_id = session('business_id');
    $departments = \App\Models\Department::where('business_id', $business_id)->get();
    $employees = \App\Models\Employee::where('business_id', $business_id)->where('status', 'active')->get();
@endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Compose Alert</h5>
            </div>
            <div class="card-body">
                <form id="broadcastForm">
                    <div class="mb-3">
                        <label class="form-label">Message / Announcement</label>
                        <textarea class="form-control" id="message" rows="4" required placeholder="Type your broadcast message here..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Priority</label>
                            <select class="form-select" id="priority" required>
                                <option value="normal">Normal</option>
                                <option value="high">High</option>
                                <option value="critical">Critical</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Target Audience</label>
                            <select class="form-select" id="target_type" required>
                                <option value="all">All Employees</option>
                                <option value="department">Specific Department</option>
                                <option value="employee">Specific Employee</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3" id="department_container" style="display: none;">
                        <label class="form-label">Select Department(s)</label>
                        <select class="form-select select2" id="department_ids" multiple>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3" id="employee_container" style="display: none;">
                        <label class="form-label">Select Employee(s)</label>
                        <select class="form-select select2" id="employee_ids" multiple>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->first_name }} {{ $emp->last_name }} ({{ $emp->employee_code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" id="sendBtn">Send Broadcast</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (window.jQuery && typeof window.jQuery.fn.select2 !== 'undefined') {
            window.jQuery('.select2').select2({
                placeholder: "Select...",
                allowClear: true
            });
        }
        
        var targetType = document.getElementById('target_type');
        
        // Function to toggle display
        function toggleDisplay() {
            let type = targetType.value;
            document.getElementById('department_container').style.display = 'none';
            document.getElementById('employee_container').style.display = 'none';
            
            if (type === 'department') {
                document.getElementById('department_container').style.display = 'block';
            } else if (type === 'employee') {
                document.getElementById('employee_container').style.display = 'block';
            }
        }

        // Add event listener
        targetType.addEventListener('change', toggleDisplay);
        
        // Call once on load in case of browser autofill
        toggleDisplay();
    });

        document.getElementById('broadcastForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            let type = document.getElementById('target_type').value;
            let targetIds = [];

            if (type === 'department') {
                let select = document.getElementById('department_ids');
                targetIds = Array.from(select.selectedOptions).map(opt => opt.value);
                if(targetIds.length === 0) { alert('Please select at least one department.'); return; }
            } else if (type === 'employee') {
                let select = document.getElementById('employee_ids');
                targetIds = Array.from(select.selectedOptions).map(opt => opt.value);
                if(targetIds.length === 0) { alert('Please select at least one employee.'); return; }
            }

            let payload = {
                message: document.getElementById('message').value,
                priority: document.getElementById('priority').value,
                target_type: type,
                target_ids: type !== 'all' ? targetIds : null
            };

            let btn = document.getElementById('sendBtn');
            btn.innerHTML = 'Sending...';
            btn.disabled = true;

            fetch('/alerts/ajax/broadcast', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload)
            })
            .then(response => response.json())
            .then(data => {
                btn.innerHTML = 'Send Broadcast';
                btn.disabled = false;
                if(data.status) {
                    alert(data.message);
                    document.getElementById('broadcastForm').reset();
                    document.getElementById('department_container').style.display = 'none';
                    document.getElementById('employee_container').style.display = 'none';
                    if(window.jQuery && typeof window.jQuery.fn.select2 !== 'undefined') {
                        window.jQuery('.select2').val(null).trigger('change');
                    }
                } else {
                    alert('Error: ' + data.message);
                }
            }).catch(err => {
                btn.innerHTML = 'Send Broadcast';
                btn.disabled = false;
                alert('Something went wrong!');
            });
        });
    });
</script>
@endsection
