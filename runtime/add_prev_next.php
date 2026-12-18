<?php
$file = 'resources/views/admin/employee/attendance/monthly.blade.php';
$content = file_get_contents($file);

$search = <<<HTML
                          <div class="col-xxl-2 col-sm-6">
                              <label class="fs-12 mb-1">Month</label>
                              <input type="month" name="month_year" class="form-control form-control-sm" value="{{ \$monthYear }}" required>
                          </div>
                          <div class="col-xxl-3 col-sm-6">
                              <label class="fs-12 mb-1">Employee</label>
                              <select name="employee_id" class="form-control form-control-sm" data-choices>
HTML;

$replace = <<<HTML
                          <div class="col-xxl-3 col-sm-6">
                              <label class="fs-12 mb-1">Month</label>
                              <div class="d-flex align-items-center">
                                  <button type="button" class="btn btn-secondary btn-sm" onclick="changeMonth(-1)"><i class="ri-arrow-left-s-line"></i></button>
                                  <input type="month" name="month_year" class="form-control form-control-sm mx-1 text-center" value="{{ \$monthYear }}" required style="font-weight: 500;">
                                  <button type="button" class="btn btn-secondary btn-sm" onclick="changeMonth(1)"><i class="ri-arrow-right-s-line"></i></button>
                              </div>
                          </div>
                          <div class="col-xxl-4 col-sm-6">
                              <label class="fs-12 mb-1">Employee</label>
                              <div class="d-flex align-items-center">
                                  <button type="button" class="btn btn-secondary btn-sm" onclick="changeEmployee(-1)"><i class="ri-arrow-left-s-line"></i></button>
                                  <div class="flex-grow-1 mx-1">
                                      <select name="employee_id" class="form-control form-control-sm" data-choices>
HTML;

if (strpos($content, 'changeMonth(-1)') === false) {
    $content = str_replace($search, $replace, $content);
    
    // Also add the script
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
    file_put_contents($file, $content);
    echo "Updated layout and script.\n";
} else {
    echo "Already exists.\n";
}
?>
