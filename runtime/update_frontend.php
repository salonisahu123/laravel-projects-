<?php
$file = 'resources/views/admin/employee/attendance/monthly.blade.php';
$content = file_get_contents($file);

if (strpos($content, '#quickReplaceModal') === false) {
    // 1. Add button
    $search = '<button type="button" class="btn btn-warning btn-sm">Recalculate</button>';
    $replace = '<button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#quickReplaceModal"><i class="ri-flashlight-line align-bottom"></i> Replace</button>' . "\n                                " . $search;
    $content = str_replace($search, $replace, $content);
    
    // 2. Add Modal
    $modalCode = <<<HTML
<!-- Quick Replace Modal -->
<div class="modal fade" id="quickReplaceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header p-3 bg-light">
                <h5 class="modal-title">Quick Replace</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('attendance.monthly.quick-replace') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-muted fs-13 mb-4">Replace attendance for entire month with this action. Attendance will be marked as 'Manually Updated' and time data will be ignored on recalculation.</p>
                    
                    @if(isset(\$selectedEmployee))
                    <div class="row mb-3">
                        <div class="col-md-4"><label class="form-label text-muted">Period</label></div>
                        <div class="col-md-8">
                            <input type="text" class="form-control-plaintext py-0 fw-medium" readonly name="month_year" value="{{ date('M-Y', strtotime(\$monthYear.'-01')) }}">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4"><label class="form-label text-muted">Employee</label></div>
                        <div class="col-md-8">
                            <input type="hidden" name="employee_id" value="{{ \$selectedEmployee->id }}">
                            <input type="text" class="form-control-plaintext py-0 fw-medium" readonly value="{{ \$selectedEmployee->user->first_name }} {{ \$selectedEmployee->user->last_name }} [{{ \$selectedEmployee->id }}]">
                        </div>
                    </div>
                    @endif
                    
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4"><label class="form-label text-muted mb-0">Existing</label></div>
                        <div class="col-md-8">
                            <select name="existing_status" class="form-select" required>
                                <option value="">- Select -</option>
                                <option value="Present">Present</option>
                                <option value="Absent">Absent</option>
                                <option value="Leave">Leave</option>
                                <option value="Holiday">Holiday</option>
                                <option value="Week Off">Week Off</option>
                                <option value="Half Day">Half Day</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4"><label class="form-label text-muted mb-0">New</label></div>
                        <div class="col-md-8">
                            <select name="new_status" class="form-select" required>
                                <option value="">- Select -</option>
                                <option value="Present">Present</option>
                                <option value="Absent">Absent</option>
                                <option value="Leave">Leave</option>
                                <option value="Holiday">Holiday</option>
                                <option value="Week Off">Week Off</option>
                                <option value="Half Day">Half Day</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal"><i class="ri-close-line me-1 align-middle"></i> Close</button>
                    <button type="submit" class="btn btn-warning"><i class="ri-flashlight-line align-middle me-1"></i> Replace</button>
                </div>
            </form>
        </div>
    </div>
</div>
HTML;
    
    // Add before @endsection
    $lastSection = strrpos($content, '@endsection');
    if ($lastSection !== false) {
        $content = substr_replace($content, $modalCode . "\n\n", $lastSection, 0);
    }
    
    file_put_contents($file, $content);
    echo "Frontend updated successfully.\n";
} else {
    echo "Already exists.\n";
}
?>
