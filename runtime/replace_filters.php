<?php
$file = 'resources/views/admin/employee/attendance/monthly.blade.php';
$content = file_get_contents($file);

// Replace Month input
$monthPattern = '/<div class="col-xxl-2 col-sm-6">\s*<label class="fs-12 mb-1">Month<\/label>\s*<input type="month" name="month_year" class="form-control form-control-sm" value="\{\{ \$monthYear \}\}" required>\s*<\/div>/is';

$monthReplace = <<<HTML
<div class="col-xxl-3 col-sm-6">
    <label class="fs-12 mb-1">Month</label>
    <div class="input-group input-group-sm">
        <button type="button" class="btn btn-outline-secondary" onclick="changeMonth(-1)"><i class="ri-arrow-left-s-line"></i></button>
        <input type="month" name="month_year" class="form-control text-center" value="{{ \$monthYear }}" required>
        <button type="button" class="btn btn-outline-secondary" onclick="changeMonth(1)"><i class="ri-arrow-right-s-line"></i></button>
    </div>
</div>
HTML;

$content = preg_replace($monthPattern, $monthReplace, $content);

// Replace Employee input wrapper
$empPattern = '/<div class="col-xxl-3 col-sm-6">\s*<label class="fs-12 mb-1">Employee<\/label>\s*<select name="employee_id" class="form-control form-control-sm" data-choices>/is';

$empReplace = <<<HTML
<div class="col-xxl-4 col-sm-6">
    <label class="fs-12 mb-1">Employee</label>
    <div class="d-flex align-items-center">
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="changeEmployee(-1)"><i class="ri-arrow-left-s-line"></i></button>
        <div class="flex-grow-1 mx-1">
            <select name="employee_id" class="form-control form-control-sm" data-choices>
HTML;

$content = preg_replace($empPattern, $empReplace, $content);

// Close the d-flex div for employee (it was a simple select before, so we have to add the closing tags and the next button after the select closes)
$empEndPattern = '/<\/select>\s*<\/div>\s*<div class="col-xxl-2 col-sm-6 d-flex align-items-end">/is';
$empEndReplace = <<<HTML
            </select>
        </div>
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="changeEmployee(1)"><i class="ri-arrow-right-s-line"></i></button>
    </div>
</div>
<div class="col-xxl-2 col-sm-6 d-flex align-items-end">
HTML;

$content = preg_replace($empEndPattern, $empEndReplace, $content);

// Also add the script if it's not there
if (strpos($content, 'changeMonth(-1)') === false) { // it might have been added by the previous script partially, let's check
    $script = <<<JS
<script>
      function changeMonth(step) {
          let monthInput = document.querySelector('input[name="month_year"]');
          if (!monthInput.value) return;
          let parts = monthInput.value.split('-');
          let date = new Date(parts[0], parseInt(parts[1]) - 1 + step, 1);
          let y = date.getFullYear();
          let m = (date.getMonth() + 1).toString().padStart(2, '0');
          monthInput.value = `\${y}-\${m}`;
          monthInput.closest('form').submit();
      }

      function changeEmployee(step) {
          let select = document.querySelector('select[name="employee_id"]');
          if (!select) return;
          let currentIndex = select.selectedIndex;
          if (currentIndex === -1) return;
          
          let newIndex = currentIndex + step;
          while(newIndex >= 0 && newIndex < select.options.length) {
              if(select.options[newIndex].value !== "") {
                  select.selectedIndex = newIndex;
                  select.closest('form').submit();
                  return;
              }
              newIndex += step;
          }
      }
      </script>
JS;
    $content = str_replace('</script>', "</script>\n" . $script, $content);
}

file_put_contents($file, $content);
echo "Replaced successfully!\n";
?>
