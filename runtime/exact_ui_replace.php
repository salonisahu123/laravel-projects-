<?php
$file = 'resources/views/admin/employee/attendance/monthly.blade.php';
$content = file_get_contents($file);

$pattern = '/<div class="row g-3 mt-1">.*?<\/form>/is';

$replace = <<<HTML
<div class="d-flex align-items-center flex-wrap gap-2 mt-3">
    <!-- Month block -->
    <div class="btn-group border border-secondary rounded overflow-hidden" role="group">
        <button type="button" class="btn btn-secondary py-1 px-3" onclick="changeMonth(-1)"><i class="ri-arrow-left-line"></i></button>
        <div class="bg-white d-flex align-items-center justify-content-center px-4" style="min-width: 140px;">
            <span class="fw-medium text-uppercase fs-13" id="monthDisplay">{{ date('M-Y', strtotime(\$monthYear.'-01')) }}</span>
            <input type="month" name="month_year" class="d-none" value="{{ \$monthYear }}" required>
        </div>
        <button type="button" class="btn btn-secondary py-1 px-3" onclick="changeMonth(1)"><i class="ri-arrow-right-line"></i></button>
    </div>

    <!-- Employee block -->
    <div class="btn-group border border-secondary rounded overflow-hidden" role="group">
        <button type="button" class="btn btn-secondary py-1 px-3" onclick="changeEmployee(-1)"><i class="ri-arrow-left-line"></i></button>
        <div class="bg-white" style="min-width: 250px;">
            <select name="employee_id" class="form-select border-0 rounded-0" style="box-shadow: none; height: 100%;">
                <option value="">Select Employee</option>
                @foreach(\$employees as \$emp)
                    <option value="{{ \$emp->user_id }}" {{ \$employeeId == \$emp->user_id ? 'selected' : '' }}>
                        {{ \$emp->first_name }} {{ \$emp->last_name }} ({{ \$emp->employee_code }})
                    </option>
                @endforeach
            </select>
        </div>
        <button type="button" class="btn btn-secondary py-1 px-3" onclick="changeEmployee(1)"><i class="ri-arrow-right-line"></i></button>
    </div>

    <!-- View Button -->
    <button type="submit" class="btn btn-secondary py-1 px-3"><i class="ri-search-line me-1"></i> View</button>
</div>
</form>
HTML;

$content = preg_replace($pattern, $replace, $content);
file_put_contents($file, $content);
echo "Replaced with exact UI structure.\n";
?>
